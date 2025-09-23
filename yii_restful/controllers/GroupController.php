<?php

namespace app\controllers;

use app\models\Group;
use yii\filters\Cors;
use yii\helpers\ArrayHelper;
use yii\rest\ActiveController;
use Yii;

class GroupController extends ActiveController
{
    public $modelClass = 'app\models\Group';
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
        // Disable the default 'index' action to implement our own
        unset($actions['index']);

        $actions['options'] = [
            'class' => 'yii\\rest\\OptionsAction',
        ];
        return $actions;
    }

    public function actionIndex()
    {
        $groups = Group::find()->with('tasks')->all();
        $formattedGroups = [];

        foreach ($groups as $group) {
            $tasksData = [];
            foreach ($group->tasks as $task) {
                $tasksData[] = [
                    'id' => $task->id,
                    'name' => $task->name,
                    'is_completed' => $task->is_done
                ];
            }
            $formattedGroups[] = [
                'id' => $group->id,
                'name' => $group->name,
                'tasks' => $tasksData,
            ];
        }

        return $formattedGroups;
    }

    public function actionAddgroup()
    {
        $model = new Group();
        $model->load(Yii::$app->getRequest()->getBodyParams(), '');
        if ($model->save()) {
            return ['status' => 'success', 'group' => $model];
        } else {
            return ['status' => 'error', 'errors' => $model->errors];
        }
    }
}