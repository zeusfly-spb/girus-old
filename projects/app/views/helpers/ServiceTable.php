<?php

class Base_View_Helper_ServiceTable extends Zend_View_Helper_Abstract{

	private function isTrip($service){
		switch($service){
			case ServiceModel::TOUR:
			case ServiceModel::EXCURSION:
				return true;
			case ServiceModel::GUIDE:
			case ServiceModel::TRANSLATOR:
				return false;
			default:
				throw new Exception("Invalid service type: $service");
		}
	}

	public function serviceTable($isSeller, $service, $list, $count, $next, $searchForm,  $isSearch){
		L('form');
		L('my');
		$isTrip = $this->isTrip($service);
		$view = $this->view;
		$sh = $view->serviceHelper();

		$html = '';
		// кнопки добавления и поиска
		$html .='<p>';
		if($isSeller){
			$url = $view->url(['service' => $service], 'seller_service_add');
			$html .='<a class="btn btn-default" href="'.$url.'">';
			$html .='<i class="fas fa-plus"></i> '.L('form-button-add');
			$html .='</a> ';
		}
		$html .='<a class="btn btn-default" onclick="$(\'#search-form\').toggle()">';
		$html .='<i class="fas fa-search"></i>  '.L('form-button-search');
		$html .='</a>';
		$html .='</p>';

		// форма поиска и кол-во найднного
		$html .='<div id="search-form"  style="display:'.($isSearch ? 'block':'none').'">';
		$html .= $searchForm;
		$html .= '</div>';
		$html .= '<p>'. L('my-services-list-rows').': '.intval($count).'</p>';
		if(empty($count))
			return $html;

		// таблица
		$html .='<div class="table-continued">';
		$html .='<table class="table table-condensed small table-tours">';
		// шапка
		$html .= '<thead><tr>';
		$html .='<th>'.L('my-services-list-code');
		$html .='<th>'.L('my-services-list-status');

		if(! $isSeller)
			$html .='<th>Рейтинг<th>Поставщик';
		
		$html .='<th>'.L('my-services-list-info');
		//$html .='<th>'.L('my-services-list-price');
		$html .=', '.L('my-services-list-dates');
		//$html .='<th>'.L('my-services-list-terms');
		$html .='<th>'.L('my-services-list-actions');

		$html .= '</tr></thead>';
		
		$html .= '<tbody>';
		$statuses = $this->view->tourStatus();
		foreach($list as $t){
			//$status = $statuses->getStatus($t->status);
			$status = $sh->getStatus($t->status);

			$html .= '<tr>';

			// Код, Статус
			$html .= '<td>'.$t->id.'</td>';
			$html .= '<td class="'.$status->class.'">';
				$html .= '<i class="'.$status->icon.'"></i> '.preg_replace('/ +/', '<br>',$status->name);
			$html .= '</td>';

			// Рейтинг, Продавец
			if(! $isSeller){
				$html .= '<td class="text-center">'.$t->rating.'</a>';
				$surl = $this->view->url(['id'=>$t->seller], 'admin_seller_view');
				$html .= '<td><a href="'.$surl.'">'.$t->_seller->orgname.'</a>';
			}

			$html .= '<td>';


			if($isTrip){

				$html .= '<div class="service-title">';
				$html .= $t->_target->_name->default;
				if(ServiceModel::isTour($t->type))
					$html .= ', '.Base_Talk::talkNumber($t->duration,'ночь', 'ночи', 'ночей');
				$html .= '</div>';
				
					
				if(!ServiceModel::isTour($t->type)){
					$m = $t->duration % 60;
					$h = ($t->duration  - $m) / 60;
					$html .= '<div>длительность '.sprintf("%d:%02d", $h, $m).'</div>';
				}
				if(!empty($t->_food))
				    $html .= '<div>'.$t->_food->_name->default.'</div>';
				$html .= '<div>откуда: '.$t->_town->_name->default.'</div>';
				
				//echo '<pre>';print_r($t->_food); die();
				
				/*


				if(! empty($t->_targets))
					$html .= '<br>+ '.implode(', ', $this->getProperty($t->_targets, 'name')).'';
				
				$html .= implode(', ', $this->getProperty($t->_langs, 'code'));
				*/
				
					
				
			}else{
				$html .= '<div class="service-title">';
				$html .= $t->_town->name;
				$html .= ", Язык: ".implode(', ', $this->getProperty($t->_langs, 'code'));
				$html .= '</div>';	
			}

			

			$html .= '<div>'.$this->offersSummary($t).'</div>';

			// условия
			$html .= '<div>';
			$html .= 'Продажа за ' .$t->pay_days.' сут';
			$html .= ', авторелиз за '.$t->stop_days.' сут';
			$html .= '</div>';
			


			$html .= '</td>';
		
			// даты и квоты
			

			
			// кнопка "открыть"
			$html .= '<td>';
				$route = $isSeller? 'seller_service_edit':'admin_service_edit';
				$url = $view->url(['id'=>$t->id, 'service' => $t->type], $route);
				$html .= '<a class="btn btn-default btn-sm" href="'.$url.'">';
				$html .= L('form-button-open').'</a>';

			$html .= '</td>';
			
			$html .= '</tr>';
			
		}
		$html .= '</tbody>';
		$html .= '</table>';
		if($next){
			$html .= '<p class="text-center">';
			$html .= '<a class="btn btn-primary btn-next" href="'.$next.'">';
			$html .= L('form-button-showmore').'</a>';
			$html .= '</p>';	
		}
		$html .= '</div>';

		$html .= $this->css();


		return $html;
	}

	private function css(){
		return '
		<style>
		.table-tours .btn{
			width: 100%;
		}
		ul.offers{
			margin: 0;
			padding-left:20px;		
		}
		.service-title{
			font-weight: 600;
		}
		
		</style>';

	}



	private function getProperty($array, $field){
		$list = [];
		if(! empty($array))
			foreach($array as $a) $list[] = $a->$field;
		return $list;
	}	
	private function getDatesInterval($array){
		$min = null; $max = null;
		foreach($array as $a){
			$val = $a->date;
			if($min == null || $min > $val) $min = $val;
			if($max == null || $max < $val) $max = $val;
		} 
		return [$min, $max];
	}	




	private function offersSummary($t){
		$offers = $t->_offers;		
		if(empty($offers))
			return "";
		$html = '';
		if(count($offers) > 1)
			$html .= Base_Talk::getVariantCount(count($offers)). ":<br>";

		if(ServiceModel::isTour($t->type))
			$html .= $this->tourOffersSummary($t);
		else
			$html .= $this->nontourOffersSummary($t);
		return $html;

	}

	private function hotelString($h){
		$str = 'Отель «'.$h->_name->default.'»‎';
		if(!empty($t->_star))
			$str .= ' '.$t->_star->name;
		if(!empty($t->_food)) 
			$str .= ', '.$t->_food->name;	
		return $str;						
	}

	// оферы туров группируем по отелям
	private function tourOffersSummary($t){
		$offers = $t->_offers;
		$html = '';
		foreach ($t->_hotels as $h){
			$html .=  $this->hotelString($h);
			$html .= '<div class="offers">';
			foreach($offers as $o)
				if($o->hotel == $h->id)
					$html .= "<div>".$this->offerString($o).'</div>';
			$html .= '</div>';

		}
	
		return $html;
	}

	
	private function nontourOffersSummary($t){
		$offers = $t->_offers;
		$html = '<ul class="offers">';
		foreach($offers as $o)
			$html .= "<li>".$this->offerString($o).'</li>';
		$html .= '</ul>';
		return $html;
	}

	private function offerString($o){
		
		// не должно быть такого!
		if(empty($o->_dates)) return "";
		
		$html = $o->_lang.': ';
		$html .= $this->getDateInfo(array_keys($o->_dates));
		$html .= ", от ".$o->price ." ₽, "; 
		$html .= Base_Talk::talkNumber($o->quota,'место', 'места', 'мест');

		/*
		$now = date('Y-m-d');
		$stock = 0;
		foreach(array_values($o->_dates) as $d)
			if($d->xdate > $now) 
				$stock += $d->stock;
		//$html .= ", свободно $stock<br>";

		*/
		return $html;

	}

	private function getDateInfo($dates){
		$count = count($dates);
		sort($dates);
		$min = $this->fmtDate($dates[0]); 
		$max = $this->fmtDate($dates[$count-1]);
		if($count == 1)
			return $min;
		if($count == 2)
			return "$min, $max";
		return "с $min по $max";
		//return Base_Talk::talkNumber($count,'дата', 'даты', 'дат')." с  $min по $max";

	}
	private function fmtDate($date){
		return preg_replace('/(\d+)-(\d+)-(\d+)/', '$3.$2.$1', $date);
	}

}



