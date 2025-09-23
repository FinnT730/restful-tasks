<?php

namespace app\models;

use yii\db\ActiveRecord;

class Group extends ActiveRecord
{

    public static function tableName()
    {
        return 'group';
    }

    public function getTasks()
    {
        return $this->hasMany(Task::class, ['group_id' => 'id']);
    }

    public function rules()
    {
        return [
            [['name'], 'required'],
            [['name'], 'unique'],
            [['name'], 'string', 'max' => 255],
        ];
    }
}