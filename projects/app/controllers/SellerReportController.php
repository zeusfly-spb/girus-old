<?php
/** 
* Кабинет поставщика - отчеты
*/

class SellerReportController extends Base_SiteController{

	public function preDispatch(){
		parent::preDispatch();
		$this->view->selectMenu = 'my';
		$this->initLang();
	}

	private function initLang(){
		// определяем язык.из запроса, затем из кук, по умолчанию ru
		$lang = $this->_request->getParam('lang');
		if(empty($lang))
			$lang = $this->_request->getCookie('lang');
		if(empty($lang))
			$lang = 'ru';
		// запоминаем в контроллере
		$this->lang = $lang;
		// запоминаем в куках
		$this->setCookie($this->getDomain(), 'lang', $lang, true);
		// настраиваем роуты
		$router = $this->getFrontController()->getRouter();
		$router->setGlobalParam('lang', $lang);
		// настраиваем тексты
		LCache::getInstance()->setLang($lang);
	}

	private function checkAuth(){
		$user = $this->auth->seller->user;
		if(!$user){
			$this->_forward('auth', 'seller');
			return null;
		}
		if($user->status == UserModel::CHECK){
			$this->_forward('wait', 'seller');
			return null;	
		}
		return $user;
	}
	
	public function indexAction(){


		$user = $this->checkAuth();
		if(! $user) return;
		$form = $this->formReport();
		$this->view->form = $form;

		$r = $this->_request;
		if(! $r->getParam('createreport')) return;
		if(!$form->isValid($r->getParams())) return;
		$vals = (object)$form->getValues();
		$vals->seller = $user->id;
		$report = $this->model()->report()->getSaleReport($vals);



		if($r->getParam('format') == 'xlsx'){
			$this->downloadReport($report);
		}else{
			$query = $r->getQuery();
			$query['format'] = 'xlsx';
			$report->urlDownload = $this->createUrl('seller_report', [], $query);
			$this->view->report = $report;	
		}
	}

	private	function downloadReport($report){
		
		// https://github.com/mk-j/PHP_XLSXWriter
		include_once('xlsxwriter.class.php');	
		$writer = new XLSXWriter();

		$info = $report->info;
		$writer->writeSheetHeader('Sheet1', ['Отчет: '. $info->report => 'string'] , ['widths'=>[20,20,20,20], 'font-style'=>'bold']);
		$writer->writeSheetRow('Sheet1', ['Группировка: '. $info->group]);
		$writer->writeSheetRow('Sheet1', ['Тип услуги: '. $info->service_type]);
		$writer->writeSheetRow('Sheet1', ['Период: '. $info->period]);
		$writer->writeSheetRow('Sheet1', ['Отчет построен по времени '.$info->timing]);
		$writer->writeSheetRow('Sheet1', ['Сформирован по данным на '.$info->created]);
		$writer->writeSheetRow('Sheet1', ['']);

		$style = ['border'=>'left,right,top,bottom', 'height'=>15, 'font-style'=>'bold'];
		$titles  = [$info->group, 'Количество заявок','Общая сумма, ₽','Средний чек, ₽'];
		$writer->writeSheetRow('Sheet1', $titles, $style);
		foreach($report->data as $l){
			$avg = $l->count ? intval(round($l->cost/$l->count)) : 0;
			$style['font-style'] = $l->total ? 'bold' : 'normal';
			$writer->writeSheetRow('Sheet1', [$l->name, $l->count, $l->cost, $avg], $style);
		}
		
		$filename = "report.xlsx";
		$this->setNoRender();
		header('Content-disposition: attachment; filename="'.XLSXWriter::sanitize_filename($filename).'"');
		header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
		header('Content-Transfer-Encoding: binary');
		header('Cache-Control: must-revalidate');
		header('Pragma: public');
		$writer->writeToStdOut();
	}

	private function formReport(){
		$conf = $this->model()->report()->getSaleReportConfig();
		$form = new Base_Form();
		$form->setMethod("get");
		L('my');

		$form->addHiddenField('createreport', 1);
		$form->addSelect('report', L('my-report-report-header'), $conf->report);
		$form->addSelect('group',  L('my-report-group-header'), $conf->group);

		$edate = date("d.m.Y");	
		list($d, $m, $y) = explode('.', $edate);
		$sdate = date('d.m.Y', mktime(0,0,0, $m, $d-7, $y));

		$form->addTextField('sdate', L('my-report-time-sdate'))->setValue($sdate);
		$form->addTextField('edate', L('my-report-time-edate'))->setValue($edate);

		$service_type = [''=>L('my-report-servicetype-all')];
		foreach(ServiceModel::getTypes() as $type => $names)
			$service_type[$type] = L('my-services-type-'.$type);
		$form->addSelect('service_type', L('my-report-servicetype-header'), $service_type)->setRequired(false);

		$form->addSubmitButton('OK', L('form-button-show'));

		$this->view->headLink()->appendStylesheet('/css/bootstrap-datetimepicker.min.css');
		$hs = $this->view->headScript();
		$hs->appendFile('/js/moment-with-locales.min.js', 'text/javascript');
		$hs->appendFile('/js/bootstrap-datetimepicker.min.js', 'text/javascript');
		$hs->captureStart(); 
		?>
		$(function(){
			var sdate = $("#sdate"), edate = $("#edate")
			sdate.datetimepicker({locale: 'ru',format: 'L'});
			edate.datetimepicker({locale: 'ru',format: 'L', useCurrent: false});
			sdate.on("dp.change", function (e) {
				edate.data("DateTimePicker").minDate(e.date);
			});
			edate.on("dp.change", function (e) {
				sdate.data("DateTimePicker").maxDate(e.date);
			});
			edate.data("DateTimePicker").minDate(sdate.data("DateTimePicker").viewDate());
		}) 
		<?php 
		$hs->captureEnd();
		
		return $form;
	}


}
