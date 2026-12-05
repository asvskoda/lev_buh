<?php

declare(strict_types=1);

namespace frontend\modules\lending\controllers;

use common\helpers\LogHelper;
use common\modules\notifications\services\ConsultingService;
use frontend\modules\main\forms\ContactForm;
use Yii;
use yii\web\Controller;
use yii\web\Request;
use yii\web\Response;

final class AccountingController extends Controller
{
    public $layout = 'accounting';

    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionCreateConsulting(Request $request): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$request->isPost) {
            Yii::$app->response->statusCode = 405;
            return ['success' => false, 'message' => 'Method not allowed'];
        }

        $payload = $request->bodyParams ?: $request->post();

        if (!empty($payload['website'])) {
            return ['success' => true];
        }

        $phoneDigits = preg_replace('/\D+/', '', (string)($payload['phone'] ?? ''));
        if (substr($phoneDigits, 0, 3) === '380') {
            $phone = '+' . substr($phoneDigits, 0, 12);
        } elseif (substr($phoneDigits, 0, 1) === '0') {
            $phone = '+38' . substr($phoneDigits, 0, 10);
        } else {
            $phone = '+380' . substr($phoneDigits, 0, 9);
        }

        $parts = array_filter([
            trim((string)($payload['service'] ?? '')),
            trim((string)($payload['package'] ?? '')),
            trim((string)($payload['message'] ?? '')),
            'Джерело: accounting',
        ]);

        $form = new ContactForm();
        $form->name = trim((string)($payload['name'] ?? ''));
        $form->email = Yii::$app->params['adminEmail'] ?? 'lev.buh.agency@gmail.com';
        $form->phone = $phone;
        $form->question = implode("\n", $parts);
        $form->formToken = (string)($payload['formToken'] ?? '');
        $form->ip = Yii::$app->request->userIP;

        if (!$form->validate()) {
            Yii::$app->response->statusCode = 422;
            return ['success' => false, 'message' => 'Validation error', 'errors' => $form->getErrors()];
        }

        try {
            /** @var ConsultingService $consultingService */
            $consultingService = Yii::$container->get(ConsultingService::class);
            $consultingService->notification($form);
        } catch (\Throwable $exception) {
            LogHelper::writeInfo(
                'Landing consulting error - ' . $exception->getMessage(),
                Yii::getAlias('@runtime/logs/consulting.log')
            );

            Yii::$app->response->statusCode = 500;
            return ['success' => false, 'message' => 'Technical error'];
        }

        return ['success' => true];
    }
}
