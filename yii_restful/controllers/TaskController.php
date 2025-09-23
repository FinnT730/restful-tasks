<?php

namespace app\controllers;

use app\models\Task;
use Yii;
use yii\filters\Cors;
use yii\rest\ActiveController;
use yii\helpers\ArrayHelper;

class TaskController extends ActiveController
{
    public $modelClass = 'app\models\Task';
    public $enableCsrfValidation = false;

    protected static function allowedDomains()
    {
        return [
            'http://127.0.0.1:7889', // Laravel frontend URL
        ];
    }

    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'corsFilter' => [
                'class' => Cors::class,
                'cors' => [
                    'Origin' => static::allowedDomains(),
                    'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
                    'Access-Control-Allow-Credentials' => true,
                    'Access-Control-Max-Age' => 3600, // Cache preflight request for 1 hour
                    'Access-Control-Allow-Headers' => ['*'], // Allow all headers
                ],
            ],
        ]);
    }

    public function actions()
    {
        $actions = parent::actions();
        $actions['options'] = [
            'class' => 'yii\\rest\\OptionsAction',
        ];
        return $actions;
    }

    public function actionAddtask()
    {
        $model = new Task();

        // The second parameter '' is important for APIs to load data from the root of the JSON
        if ($model->load(Yii::$app->getRequest()->getBodyParams(), '')) {
            if ($model->save()) {
                Yii::$app->response->setStatusCode(201); // Created
                return $model;
            } elseif (!$model->hasErrors()) {
                throw new \yii\web\ServerErrorHttpException('Failed to create the object for unknown reason.');
            }
        }

        // Return validation errors
        return $model;
    }

    public function actionFinishtask()
    {
        $id = Yii::$app->getRequest()->getBodyParams()['id'];
        $task = Task::findOne($id);
        if ($task) {
            $task->is_done = true;
            if ($task->save()) {
                return $task;
            } elseif (!$task->hasErrors()) {
                throw new \yii\web\ServerErrorHttpException('Failed to update the object for unknown reason.');
            }
        } else {
            throw new \yii\web\NotFoundHttpException("Task with ID $id not found.");
        }
    }

}

