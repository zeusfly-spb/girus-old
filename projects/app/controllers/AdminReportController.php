<?php
/** 
* Кабинет поставщика - отчеты
*/

class AdminReportController extends Base_AdminController{

	public function preDispatch(){
		parent::preDispatch();
		if(! $this->checkAuth())
			return;
		$this->view->selectMenu = 'admin_report';
	}

	public function indexAction(){

		$form = $this->formReport();
		$this->view->form = $form;

		$r = $this->_request;
		if(! $r->getParam('createreport')) return;
		if(!$form->isValid($r->getParams())) return;
		$vals = (object)$form->getValues();
		//$vals->seller = $user->id;
		$report = $this->model()->report()->getSaleReport($vals, true);



		if($r->getParam('format') == 'xlsx'){
			$this->downloadReport($report);
		}else{
			$query = $r->getQuery();
			$query['format'] = 'xlsx';
			$report->urlDownload = $this->createUrl('admin_report', [], $query);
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
		$writer->writeSheetRow('Sheet1', ['Поставщик: '. $info->seller]);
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
		$conf = $this->model()->report()->getSaleReportConfig(true);
		$form = new Base_Form();
		$form->setMethod("get");

		$form->addHiddenField('createreport', 1);
		$form->addSelect('report', 'Тип отчета', $conf->report);
		$form->addSelect('group', 'Группировка', $conf->group);

		$edate = date("d.m.Y");	
		list($d, $m, $y) = explode('.', $edate);
		$sdate = date('d.m.Y', mktime(0,0,0, $m, $d-7, $y));

		$form->addTextField('sdate', 'Начальная дата')->setValue($sdate);
		$form->addTextField('edate', 'Конечная дата')->setValue($edate);

		$service_type = [''=>'Все типы'];
		foreach(ServiceModel::getTypes() as $type => $names)
			$service_type[$type] = $names[0];
		$form->addSelect('service_type', 'Тип услуги', $service_type)->setRequired(false);

		$sellers = [''=>'Все поставщики'] + $this->model()->user()->getSellersNameMap();
		$form->addSelect('seller', 'Поставщик', $sellers)->setRequired(false);

		$form->addSubmitButton('OK', 'Показать');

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
