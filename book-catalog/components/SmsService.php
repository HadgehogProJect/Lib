<?php

namespace app\components;

use GuzzleHttp\Client; 
use yii\base\Component;
use Yii; 

class SmsService extends Component
{
    const API_URL = 'https://smspilot.ru/api.php';
    const API_KEY = 'XXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZXXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZ';

    private $httpClient;

    public function __construct(Client $httpClient = null, $config = [])
    {
        parent::__construct($config);
        $this->httpClient = $httpClient ?: new Client();
    }

    public function sendNewBookNotification($phoneNumber, $authorName, $bookTitle)
    {
        $message = "Новая книга от {$authorName}: '{$bookTitle}'";
        Yii::info("Начинаем процесс отправки SMS. Номер: {$phoneNumber}, Сообщение: {$message}", 'sms');

        $params = [
            'send' => $message,
            'to' => $phoneNumber,
            'apikey' => self::API_KEY,
            'format' => 'json',
        ];

        try {
            $logParams = $params;
            $logParams['apikey'] = '***HIDDEN***'; 
            Yii::info("Подготовлены параметры для запроса к API: " . json_encode($logParams, JSON_UNESCAPED_UNICODE), 'sms');

            $response = $this->httpClient->post(self::API_URL, [
                'form_params' => $params 
            ]);

            $responseBody = $response->getBody()->getContents();
            Yii::info("Получен ответ от API: {$responseBody}", 'sms');

            $responseData = json_decode($responseBody, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Yii::error("Ошибка декодирования JSON ответа от API: " . json_last_error_msg(), 'sms');
                Yii::error("Тело ответа: {$responseBody}", 'sms');
                return false;
            }

            if (isset($responseData['error'])) {
                $errorCode = $responseData['error']['code'] ?? 'unknown';
                $errorDesc = $responseData['error']['description_ru'] ?? $responseData['error']['description'] ?? 'unknown error';
                Yii::error("API вернул ошибку при отправке на {$phoneNumber}: [Код: {$errorCode}] {$errorDesc}", 'sms');
                return false;
            }

            if (isset($responseData['send']) && is_array($responseData['send'])) {
                foreach ($responseData['send'] as $result) {
                    $sentPhone = $result['phone'] ?? 'unknown';
                    $serverId = $result['server_id'] ?? 'unknown';
                    $status = $result['status'] ?? 'unknown';
                    $price = $result['price'] ?? 'unknown';

                    Yii::info("SMS успешно отправлена на {$sentPhone}. ID в системе smspilot: {$serverId}, Статус: {$status}, Стоимость: {$price}", 'sms');
                }
                return true; 
            } else {
                Yii::warning("Непредвиденная структура ответа API при отправке на {$phoneNumber}: " . json_encode($responseData, JSON_UNESCAPED_UNICODE), 'sms');
                return false;
            }

        } catch (\GuzzleHttp\Exception\RequestException $e) {
            Yii::error("Ошибка запроса к API smspilot.ru для номера {$phoneNumber}: " . $e->getMessage(), 'sms');
            if ($e->hasResponse()) {
                $response = $e->getResponse();
                Yii::error("Статус-код ответа: " . $response->getStatusCode(), 'sms');
                Yii::error("Тело ответа: " . $response->getBody()->getContents(), 'sms');
            }
            return false;
        } catch (\Exception $e) {
            Yii::error("Непредвиденная ошибка при отправке SMS на {$phoneNumber}: " . $e->getMessage(), 'sms');
            Yii::error("Стек вызовов: " . $e->getTraceAsString(), 'sms');
            return false;
        }
    }
}