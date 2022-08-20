<?php
/**
 * This is the template for generating a CRUD controller class file.
 */

use yii\db\ActiveRecordInterface;
use yii\helpers\StringHelper;


/* @var $this yii\web\View */
/* @var $generator yii\gii\generators\crud\Generator */

$controllerClass = StringHelper::basename($generator->controllerClass);
$modelClass = StringHelper::basename($generator->modelClass);
$searchModelClass = StringHelper::basename($generator->searchModelClass);
if ($modelClass === $searchModelClass) {
    $searchModelAlias = $searchModelClass . 'Search';
}

/* @var $class ActiveRecordInterface */
$class = $generator->modelClass;
$pks = $class::primaryKey();
$urlParams = $generator->generateUrlParams();
$actionParams = $generator->generateActionParams();
$actionParamComments = $generator->generateActionParamComments();

echo "<?php\n";
?>

namespace <?= StringHelper::dirname(ltrim($generator->controllerClass, '\\')) ?>;

use Yii;
use <?= ltrim($generator->modelClass, '\\') ?>;
<?php if (!empty($generator->searchModelClass)): ?>
use <?= ltrim($generator->searchModelClass, '\\') . (isset($searchModelAlias) ? " as $searchModelAlias" : "") ?>;
<?php else: ?>
use yii\data\ActiveDataProvider;
<?php endif; ?>
use <?= ltrim($generator->baseControllerClass, '\\') ?>;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
<?php
$pkColumn='id';
if (count($pks) === 1) {
    $condition = '$id';
    $pkColumn = 'id';
} else {
    $condition = [];
    foreach ($pks as $pk) {
        $condition[] = "'$pk' => \$$pk";
		$pkColumn = $pk;
    }
    $condition = '[' . implode(', ', $condition) . ']';
}
?>
/**
 * <?= $controllerClass ?> implements the CRUD actions for <?= $modelClass ?> model.
 */
class <?= $controllerClass ?> extends <?= StringHelper::basename($generator->baseControllerClass) . "\n" ?>{
	/**
	* {@inheritdoc}
	*/
	public function behaviors() {
		return [
			'verbs' => [
				'class' => VerbFilter::className(),
				'actions' => [
					'delete' => ['POST'],
				],
			],
			'access' => [
				'class' => \yii\filters\AccessControl::className(),
				//'only' => ['index', 'create'],
				'rules' => [
					[
						'allow' => true, //todos los usuarios
						//'actions' => ['create', 'error'],
						'roles' => ['@'],
					],
					/*[
					'allow' => true,
						//'actions' => ['index', 'create', 'update', 'view', 'delete', 'deletegroup', 'order', 'excel'],
						'roles' => ['@'],
						'matchCallback' => function ($rule, $action){
							return \backend\modules\user\models\Typeuser::getAccessPermission($this->module->id, $this->id, $action->id);
						}
					],*/
				],
			],
		];
	}

	/**
	* Lists all <?= $modelClass ?> models.
	* @return mixed
	*/
	public function actionIndex(){
<?php if (!empty($generator->searchModelClass)): ?>
		$searchModel = new <?= isset($searchModelAlias) ? $searchModelAlias : $searchModelClass ?>();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
<?php else: ?>
		$dataProvider = new ActiveDataProvider([
			'query' => <?= $modelClass ?>::find(),
		]);

		return $this->render('index', [
			'dataProvider' => $dataProvider,
		]);
<?php endif; ?>
	}

	/**
	* Displays a single <?= $modelClass ?> model.
	* <?= implode("\n     * ", $actionParamComments) . "\n" ?>
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionView(<?= $actionParams ?>){
		return $this->renderPartial('view', [
			'model' => $this->findModel(<?= $actionParams ?>),
		]);
	}

	/**
	* Creates a new <?= $modelClass ?> model.
	* If creation is successful, the browser will be redirected to the 'view' page.
	* @return mixed
	*/
	public function actionCreate(){
		$model = new <?= $modelClass ?>();

		if ($model->load(Yii::$app->request->post())) {
			if($model->save())
				return $model-><?= $pkColumn ?>;
        }

        return $this->renderPartial('_form', [
			'model' => $model,
		]);
	}

	/**
	* Updates an existing <?= $modelClass ?> model.
	* If update is successful, the browser will be redirected to the 'view' page.
	* <?= implode("\n     * ", $actionParamComments) . "\n" ?>
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionUpdate(<?= $actionParams ?>){
		$model = $this->findModel(<?= $actionParams ?>);

		if ($model->load(Yii::$app->request->post())) {
			if($model->save())
				return $model-><?= $pkColumn ?>;
		}

		return $this->renderPartial('_form', [
			'model' => $model,
		]);
	}

	/**
	* Deletes an existing <?= $modelClass ?> model.
	* If deletion is successful, the browser will be redirected to the 'index' page.
	* <?= implode("\n     * ", $actionParamComments) . "\n" ?>
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionDelete(<?= $actionParams ?>){
		$this->findModel(<?= $actionParams ?>)->delete();
		return 1;
    }
	<?php
	$colNames = $generator->getColumnNames();
	$cols = 0;
	if(in_array('sort', $colNames)):
	$colsNameSel = $colNames[0].", ".$colNames[1].", sort";
	?>
	/***************Sort Model ****************/
	public function actionSorted() {
		$model = new <?= $modelClass ?>();
		$listItem = $model->find()->select("<?= $colsNameSel; ?>")->orderBy(['sort'=>SORT_ASC])->all();
		if(isset($_POST["orderList"])){
			$model->saveSorted($_POST["orderList"]);
			return $this->redirect(['index']);
		}
		return $this->render('sorted', [
			'listItem' => $listItem
		]);
	}
	<?php endif; ?>
	
	/***************delete Group Model ****************/
	public function actionDeletegroup(){
        $ids=$_POST["keys"];
		$del=<?= $modelClass ?>::deleteGroup($ids);
		return $del;
	}

    /**
     * Finds the <?= $modelClass ?> model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * <?= implode("\n     * ", $actionParamComments) . "\n" ?>
     * @return <?=                   $modelClass ?> the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
	protected function findModel(<?= $actionParams ?>){
		if (($model = <?= $modelClass ?>::findOne(<?= $condition ?>)) !== null){
			return $model;
		}

		throw new NotFoundHttpException(<?= $generator->generateString('The requested page does not exist.') ?>);
	}
}
