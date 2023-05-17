<?php

namespace frontend\controllers;

use frontend\models\ResendVerificationEmailForm;
use frontend\models\VerifyEmailForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\LoginForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\SignupForm;
use frontend\models\ContactForm;
use api\modules\v1\models\CmsPageApi;
use api\modules\v1\models\CmsCategoryApi;
use api\modules\v1\models\CmsPackageApi;
use backend\models\CmsPackage;
use yii\data\ActiveDataProvider;
use backend\models\CmsCategory;
use backend\models\search\CmsPackageSearch;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    //public $layout = "main-web";
    public function behaviors()
    {
        Yii::$app->language = Yii::$app->request->get("lang", "es");
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
            'captcha' => [
                'class' => \yii\captcha\CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex(){
        $queryPkg = CmsPackage::find();
        $trekkingList = new ActiveDataProvider([
            'query' => $queryPkg,
            'pagination' => [
                'pageSize' => 4,
            ],
        ]);
        $queryPkg->andWhere('packageId IS NULL');
        $queryPkg->andFilterWhere([
            'publish' => 1,
            'categoryId' => 1
        ]);
        
        $queryCtg = CmsCategory::find();
        $categoryList = new ActiveDataProvider([
            'query' => $queryCtg,
            'pagination' => [
                //'pageSize' => 4,
            ],
        ]);
        $queryCtg->andWhere('categoryId IS NULL');
        $queryCtg->andFilterWhere([
            'visible' => 1,
        ]);
        
        return $this->render('index',[
            'trekkingList' => $trekkingList->getModels(),
            'categoryList' => $categoryList->getModels()
        ]);
    }
    
    public function actionPage($url){
        $page = CmsPageApi::findOne(['url'=>$url, 'publish'=>1]);
        return $this->render('page', ['model'=>$page]);
    }
    public function actionCategory($url){
        $category = CmsCategoryApi::findOne(['url'=>$url, 'visible'=>1]);
        if(Yii::$app->language=="es"){
        }
        else{
        }
        $sqlc = "SELECT * FROM `cms_category` WHERE `url` = :url AND visible = 1 AND language = :lang";
        $model = Yii::$app->db->createCommand($sqlc, [':url'=>$url, ':lang'=>Yii::$app->language])->queryOne();
        $model = (object) $model;
        
        $searchModel = new CmsPackageSearch();
        $providerPackages = $searchModel->search(Yii::$app->request->queryParams);
        $providerPackages->pagination->pageSize = 8;
        $providerPackages->query->andWhere('packageId IS NULL');
        
        $sqlp = "SELECT * FROM `category_packages` WHERE `categoryId`=:catId AND language = :lang";
        $packages = Yii::$app->db->createCommand($sqlp, [':catId'=>Yii::$app->language=="es"?$model->id:$model->categoryId, ':lang'=>Yii::$app->language])->queryAll();
        return $this->render('category', ['model'=>$category, 'category1'=>$model, 'packages' => $packages, 'providerPackages'=>$providerPackages]);
    }
    public function actionPackage($url){
        $package = CmsPackageApi::findOne(['url'=>$url, 'publish'=>1]);
        $sql = "SELECT * FROM `cms_package_gallery` WHERE `packageId`= :id";
        $galleryList = Yii::$app->db->createCommand($sql, [":id"=>$package->id])->queryAll(\PDO::FETCH_OBJ);
        $days = \backend\models\CmsPackageContent::find()->andWhere(['typeContent'=>0, 'packageId'=>$package->id])->all();
        $indications = \backend\models\CmsPackageContent::find()->andWhere(['typeContent'=>1, 'packageId'=>$package->id])->all();
        $aditionals = \backend\models\CmsPackageContent::find()->andWhere(['typeContent'=>2, 'packageId'=>$package->id])->all();
        $sql = "SELECT * FROM `cms_package` WHERE `categoryId`=$package->categoryId AND language='$package->language' AND id!=$package->id LIMIT 5";
        $others = \Yii::$app->db->createCommand($sql)->queryAll(\PDO::FETCH_OBJ);
        
        return $this->render('package', [
            'model'=>$package,
            'galleryList' => $galleryList,
            'days'=>$days,
            'indications' => $indications,
            'aditionals' => $aditionals,
            'others' => $others
        ]);
    }

    /**
     * Logs in a user.
     *
     * @return mixed
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logs out the current user.
     *
     * @return mixed
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return mixed
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail(Yii::$app->params['adminEmail'])) {
                Yii::$app->session->setFlash('success', 'Thank you for contacting us. We will respond to you as soon as possible.');
            } else {
                Yii::$app->session->setFlash('error', 'There was an error sending your message.');
            }

            return $this->refresh();
        }

        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return mixed
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    /**
     * Signs user up.
     *
     * @return mixed
     */
    public function actionSignup()
    {
        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post()) && $model->signup()) {
            Yii::$app->session->setFlash('success', 'Thank you for registration. Please check your inbox for verification email.');
            return $this->goHome();
        }

        return $this->render('signup', [
            'model' => $model,
        ]);
    }

    /**
     * Requests password reset.
     *
     * @return mixed
     */
    public function actionRequestPasswordReset()
    {
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');

                return $this->goHome();
            }

            Yii::$app->session->setFlash('error', 'Sorry, we are unable to reset password for the provided email address.');
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    /**
     * Resets password.
     *
     * @param string $token
     * @return mixed
     * @throws BadRequestHttpException
     */
    public function actionResetPassword($token)
    {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'New password saved.');

            return $this->goHome();
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    /**
     * Verify email address
     *
     * @param string $token
     * @throws BadRequestHttpException
     * @return yii\web\Response
     */
    public function actionVerifyEmail($token)
    {
        try {
            $model = new VerifyEmailForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }
        if (($user = $model->verifyEmail()) && Yii::$app->user->login($user)) {
            Yii::$app->session->setFlash('success', 'Your email has been confirmed!');
            return $this->goHome();
        }

        Yii::$app->session->setFlash('error', 'Sorry, we are unable to verify your account with provided token.');
        return $this->goHome();
    }

    /**
     * Resend verification email
     *
     * @return mixed
     */
    public function actionResendVerificationEmail()
    {
        $model = new ResendVerificationEmailForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');
                return $this->goHome();
            }
            Yii::$app->session->setFlash('error', 'Sorry, we are unable to resend verification email for the provided email address.');
        }

        return $this->render('resendVerificationEmail', [
            'model' => $model
        ]);
    }
}
