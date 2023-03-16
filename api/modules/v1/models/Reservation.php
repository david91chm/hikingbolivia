<?php
namespace api\modules\v1\models;

use Yii;
use yii\base\Model;
use common\models\User;
use backend\models\UsrPerson;
use backend\models\CmsReservation;

/**
 * Signup form
 */
class Reservation extends Model{
    public $id;
    public $fullName;
    public $email;
    public $dateTo;
    public $travelers;
    public $message;
    public $packageId;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['fullName', 'trim'],
            ['fullName', 'required'],
            //['username', 'unique', 'targetClass' => '\common\models\User', 'message' => 'This username has already been taken.'],
            ['fullName', 'string', 'min' => 2, 'max' => 255],

            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            //['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'This email address has already been taken.'],

            ['dateTo', 'required'],
            ['dateTo', 'date', 'format' => 'php:Y-m-d'],
            
            ['travelers', 'required'],
            ['travelers', 'number'],
            
            ['message', 'string'],
            ['message', 'required'],
            ['message', 'safe'],
            
            [['packageId', 'id'], 'number'],
            [['packageId'], 'required']
        ];
    }

    /**
     * Signs user up.
     *
     * @return bool whether the creating new account was successful and email was sent
     */
    public function register(){
        if (!$this->validate()) {
            return null;
        }
        
        $person = new UsrPerson();
        if($psn = $person->findOne(["email"=>$this->email])){
            $person = $psn;
        }
        else{
            $person->email = $this->email;
        }
        $names = explode(" ", $this->fullName);
        $person->name = $this->fullName;
        $person->firstName = $names[0];
        $person->lastName = isset($names[1])?$names[1]:"-";
        if($person->save()){
            $reservation = new CmsReservation();
            $reservation->dateIn = date("Y-m-d H:i:s");
            $reservation->dateTo = $this->dateTo;
            $reservation->packageId = $this->packageId;
            $reservation->message = $this->message;
            $reservation->personId = $person->id;
            $reservation->travelers = $this->travelers;
            $reservation->save();
            //$this->__set("id", $reservation->id);
            $this->id = $reservation->id;
            //print_r($reservation->getErrors()); exit();
            return $this;
        }

    }

    /**
     * Sends confirmation email to user
     * @param User $user user model to with email should be send
     * @return bool whether the email was sent
     */
    protected function sendEmail($user)
    {
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
                ['user' => $user]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($this->email)
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();
    }
}
