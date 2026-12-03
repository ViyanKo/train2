<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "app".
 *
 * @property int $id
 * @property int $user_id
 * @property int $course_id
 * @property string $start_date
 * @property string $payment
 * @property string|null $feedback
 *
 * @property Course $course
 * @property User $user
 */
class App extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'app';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['feedback'], 'default', 'value' => null],
            [['payment'], 'default', 'value' => 'Наличными'],
            [['user_id', 'course_id', 'start_date'], 'required'],
            [['user_id', 'course_id'], 'integer'],
            [['start_date'], 'safe'],
            [['payment', 'feedback'], 'string'],
            [['course_id'], 'exist', 'skipOnError' => true, 'targetClass' => Course::class, 'targetAttribute' => ['course_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'ID пользователя',
            'course_id' => 'ID курса',
            'start_date' => 'Дата начала',
            'payment' => 'Способ оплаты',
            'feedback' => 'Отзыв',
        ];
    }

    /**
     * Gets query for [[Course]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourse()
    {
        return $this->hasOne(Course::class, ['id' => 'course_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

}
