<?php


class Base_View_Helper_ServiceView extends Zend_View_Helper_Abstract{

	public function serviceView($isSeller, $srv){
		$service = $srv->type;
		$isTrip = $this->isTrip($service);
		$isTour = $service == ServiceModel::TOUR;
		$view = $this->view;
		$t = $srv;

		$html = '';

		$html .= '<h3>Основная информация</h3>';
		$html .= '<div class="name-val clearfix">';
		if(! $isSeller){
			$html .= '<div><div class="name">Рейтинг</div><div class="val">'.$t->rating.'</div></div>';
		}
		if($isTrip){
			$html .= '<div><div class="name">Направление</div><div class="val">'.$t->_target->_name->default.'</div></div>';
			$names  = implode(', ', $this->getNames($t->_targets));
			$html .= '<div><div class="name">Доп. направления</div><div class="val">'.$names.'</div></div>';
			$html .= '<div><div class="name">Откуда</div><div class="val">'.$t->_town->_name->default.'</div></div>';
			$names = implode(', ',$this->getNames($t->_sights));
			$html .= '<div><div class="name">Места</div><div class="val">'.$names.'</div></div>';
		}
		//print_r($t->langs); die();
		$names = implode(', ', $this->getNames($t->_langs));
		$html .= '<div><div class="name">Языки</div><div class="val">'.$names.'</div></div>';
		
		if($isTrip){
			if($isTour){
				$html .= '<div><div class="name">Количество ночей</div><div class="val">'.$t->duration.'</div></div>';



			}else{ 
				$m = $t->duration % 60;
				$h = ($t->duration  - $m) / 60;
				$duration = sprintf("%d:%02d", $h, $m);
				$html .= '<div><div class="name">Продолжительность</div><div class="val">'.$duration.'</div></div>';
				$html .= '<div><div class="name">Время начала</div><div class="val">';
				if(empty($t->timetable) || $t->timetable == '[]')
					$html .= 'индивидуально';
				else
					$html .=implode(', ', json_decode($t->timetable));
				$html .= '</div></div>';
				$html .= '<div><div class="name">Тип питания</div><div class="val">'.$t->_food->_name->default.'</div></div>';
			}
			
		}

		
		$html .= '<div><div class="name">Срок оплаты</div><div class="val">'.$t->pay_days.' сут</div></div>';
		$html .= '<div><div class="name">Срок авторелиза</div><div class="val">'.$t->stop_days.' сут</div></div>';






		$terms = $t->terms;
		if(empty($terms)){
			$terms = 'штраф 100%'; 
		}else{
			$rules = [];
			foreach(json_decode($terms) as $term){
				$rules[] = 	$term[0].'% за '.Base_Talk::talkNumber($term[1],'день', 'дня', 'дней');
			}
			$terms = 'штраф '.implode(', ', $rules).', иначе 100%';
		}
		$html .= '<div><div class="name">Правила аннуляции</div><div class="val"> '.$terms.'</div></div>';

		$html .= '</div>';


		if ($isTour) {
            $html .= '<h3>Проживание</h3>';

            $html .= '<table  class="table" style="width:auto">';
            $html .= '<tr>';
            $html .= '<th>Название отеля</th>';
            $html .= '<th>Категория</th>';
            $html .= '<th>Питание</th>';
            $html .= '<th>Описание</th>';
            foreach ($t->_hotels as $h) {
                $html .= '<tr>';
                $html .= '<td>' . $h->_name->default;
                $html .= '<td>' . (empty($h->_star) ? "" : $h->_star->_name->default);
                $html .= '<td>' . (empty($h->_food) ? "" : $h->_food->_name->default);
                $html .= '<td>' . $h->_info->default;

            }
            $html .= '</table>';
        }



		$html .= $this->offersInfo($t, $isSeller);



		if(! empty($t->_teaser)){
			$html .= '<h3>Краткое описание</h3>';
			foreach (get_object_vars($t->_teaser) as $lang => $text)
				if($lang != 'default')
					$html .= "<div>$lang: $text</div>";
		}
		if(! empty($t->_info)){
			$html .= '<h3>Полное описание</h3>';
			foreach (get_object_vars($t->_info) as $lang => $text)
				if($lang != 'default')
					$html .= "<div>$lang: $text</div>";
		}
		if(! empty($t->_program)){

			$html .= '<h3>Программа</h3>';
			$html .= '<div>';
			foreach($t->_program as $p){
				$html .= '<div style="margin-left:120px;position:relative;min-height:120px;	">';
				if(! empty($p->img))
					$html .= '<img src="'.$view->media($p->img).'" class="media-icon" style="position:absolute;left:-120px">';
				$html .= '<div style="font-size:1.2em;font-weight:bold">'.$p->title->default.'</div>';
				$html .= '<div>'.$p->text->default.'</div>';
				$html .= '</div>';
			} 
				
			$html .= '</div>';
		}


		
		if($isTrip){
			$html .= '<h3>Обложка</h3>';
			$html .= '<img src="'.$view->media($t->img).'" class="media-icon">';

			$html .= '<h3>Фотогалерея</h3>';

			$html .= '<div>';
			if(! empty($t->gallery))
				foreach(json_decode($t->gallery) as $g)
					$html .= ' <img src="'.$view->media($g->img).'" class="media-icon">';
			$html .= '</div>';
		}

		

		return $html;
	}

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

	private function getNames($array){
		$list = [];
		if(! empty($array))
			foreach($array as $a)
				$list[] = isset($a->_name) ? $a->_name->default : $a->name;
		return $list;

	}	




	private function getProperty($array, $field){
		$list = [];
		if(! empty($array))
			foreach($array as $a) $list[] = $a->$field;
		return $list;
	}	


	private function hotelString($h){
		$str = 'Отель «'.$h->_name->default.'»‎';
		if(!empty($t->_star))
			$str .= ' '.$t->_star->name;
		if(!empty($t->_food)) 
			$str .= ', '.$t->_food->name;	
		return $str;						
	}



	private function offersInfo($t, $isSeller){
		$offers = $t->_offers;
		$count = count($offers);
		if($count == 0) return ""; # не бывает!
		
		$title = 'Цены, даты и квоты';

		if($count  == 1)
			return "<h3>$title</h3>".$this->offerInfo($offers[0], $isSeller);

		$vars = Base_Talk::getVariantCount($count);

		$html = "<h3>$title ($vars)</h3>"; 

		$html.= '<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">';

		$n = 0;
		foreach ($offers as $offer){
			$n++;
			$title = "$n) ".$offer->_lang.': ';

			if(! empty($offer->hotel))
				foreach ($t->_hotels as $h){
					if($offer->hotel == $h->id){
						$title .= $this->hotelString($h).', ';
						break;
					}
				}

			$title .= $this->getDateInfo(array_keys($offer->_dates));
			$title .= ",  от ".$offer->price ." ₽";
			
			$body = $this->offerInfo($offer, $isSeller);
			$html .=  $this->panel($n, $title, $body);
		}
		$html .= '</div>';
		return $html;
	}

	private function panel($n, $title, $body){
		$id = 'collapse'.$n;

		$html = '<div class="panel panel-default">';
		$html .= '<div class="panel-heading" role="tab" id="headingOne">';
  		$html .= '<h4 class="panel-title">';
    	$html .= '<a role="button" data-toggle="collapse" data-parent="#accordion" ';
    	$html .= 'href="#'.$id.'"';
    	$html .= 'aria-expanded="'.($n == 1 ? "true" : "false").'" ';
    	$html .= ' aria-controls="'.$id.'">';
    	$html .= $title;
    	$html .= '</a></h4></div>';

    	$html .= '<div id="'.$id.'" class="panel-collapse collapse '.($n == 1 ? "in" :"").'" role="tabpanel" aria-labelledby="headingOne">';
  		$html .= '<div class="panel-body">';
  		$html .= $body;
  		$html .= '</div></div></div>';
  		return $html;

	}

		
	private function offerInfo($offer, $isSeller){
		$t = $offer;
		$isTrip = $this->isTrip($t->type);
		$isTour = $t->type == ServiceModel::TOUR;



		$html = '';
		$prices = json_decode($t->prices);
		$prices_partner = json_decode($t->prices_partner);

		
		if($isTrip){
			$html .= '<table  class="table text-right" style="width:auto">';
			$html .= '<tr>';
			$html .= '<th>Размещение</th>';
			$html .= '<th>Продажная цена</th>';
			$html .= '<th>Комиссия Поставщика</th>';
			if(! $isSeller && ! empty($prices_partner)){
				$html .= '<th>Комиссия системы</th>';
				$html .= '<th>Цена Партнера</th>';
			}
			$html .= '</tr>';	
			$list = $isTour ? Placement::getPlacements() : Placement::getPriceExcursion();
			foreach($list as $i => $name){
				if(! isset($prices[$i]))
					continue;
				$p = $prices[$i];
				if(empty($p))
					continue;
				$html .= '<tr>';
				$html .= '<td class="text-left">'.$name.'</td>';
				
				$html .= '<td>'.$p[0].' ₽</td>';
				$html .= '<td>'.$p[1].' '.$p[2].'</td>';
				if(! $isSeller && ! empty($prices_partner)){
					$pp = $prices_partner[$i];
					$html .= (isset($pp[1]) && isset($pp[2]))?'<td>'.$pp[1].' '.$pp[2].'</td>':'<td></td>';
					$html .= '<td>'.$pp[0].' ₽</td>';
				}
				$html .= '</tr>';	
			}
			$html .= '</table>';
			
		}else{
			$html .= '<table  class="table text-right" style="width:auto">';

			$p = $prices[0];
			
			$html .= '<tr><th class="text-left">Продажная цена</th><td class="text-right">'.$p[0].' ₽</td>';
			$html .= '<tr><th class="text-left">Комиссия Поставщика</th><td class="text-right">'.$p[1].' '.$p[2].'</td>';
			if(! $isSeller && ! empty($prices_partner)){
				$pp = $prices_partner[0];
				$html .= '<tr><th class="text-left">Комиссия системы</th><td class="text-right">'.$pp[1].' '.$pp[2].'</td>';
				$html .= '<tr><th class="text-left">Цена Партнера</th><td class="text-right">'.$pp[0].' ₽</td>';
			}
			$html .= '</table>';
		}


		

		$html .= '<table  class="table qtable-condensed text-center" style="width:auto">';
		$html .= '<tr>';
		$html .= '<th>Дата</th>';
		$html .= '<th>Квота</th>';
		if($isTour) 
			$html .= '<th>2-местная</th><th>1-местная</th>';
		$html .= '<th>Бронь</th>';
		if($isTour) 
			$html .= '<th>2-местная</th><th>1-местная</th>';
		$html .= '<th>Авторелиз</th>';
		$html .= '</tr>';	
		
		
		$today = date('Y-m-d');
		foreach($t->_dates as $d){
			$is_sale = $d->stock && $d->xdate > $today;  
			$html .= '<tr '.($is_sale ? '' : 'class="text-muted"').'>';
			$html .= '<td>'.$this->fmtDate($d->date).'</td>';
			$html .= '<td>'.$d->stock.'</td>';
			if($isTour) 
				$html .= '<td>'.$d->stock2.'</td><td>'.$d->stock1.'</td>';
			$html .= '<td>'.$d->qty.'</td>';
			if($isTour) 
				$html .= '<td>'.$d->qty2.'</td><td>'.$d->qty1.'</td>';
		
			$html .= '<td>'.$this->fmtDate($d->xdate).'</td>';
			$html .= '</tr>';	
		}
		$html .= '</table>';
		
		return $html;

	}




	private function getDateInfo($dates){
		$count = count($dates);
		if($count == 0) return '';
		sort($dates);
		$min = $this->fmtDate($dates[0]); 
		$max = $this->fmtDate($dates[$count-1]);
		if($count == 1)
			return $min;
		if($count == 2)
			return "$min, $max";
		#$count = Base_Talk::talkNumber($count,'дата', 'даты', 'дат');
		return "с $min по $max";

	}
	private function fmtDate($date){
		return preg_replace('/(\d+)-(\d+)-(\d+)/', '$3.$2.$1', $date);
	}




}



