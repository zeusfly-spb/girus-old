<?php

class Base_View_Helper_AdminMenu extends Zend_View_Helper_Abstract{

	public function adminMenu(){
		return $this;
	}


	public function render($selected){

		$menu = $this->getMenu();

		$html = '';
		$view = $this->view;
		foreach($menu as $name => $submenu){

			$class = 'submenu';
			foreach($submenu as $sname => $sroute){
				$isSelected = $name == 'Услуги'? ($sroute == $this->view->service) : ($sroute == $selected);
				if($isSelected){
					$class .= ' open';
					break;
				}
			}

			$html .=  '<li class="'.$class.'">';
			$html .= '<a href="#">'.$name.' <span class="caret"></span></a>';
			$html .=  '<ul class="">';
			foreach($submenu as $sname => $sroute){
				if($name == 'Услуги'){
					$url =  $view->url(['service' => $sroute], 'admin_service');
					$isSelected = ($sroute == $this->view->service);
				}else{
					$url =  $view->url(array(), $sroute);
					$isSelected = ($sroute == $selected);
				}
				$html .= '<li';
				if($isSelected)
					$html .=  ' class="active"';
				$html .= '><a href="'.$url.'">'.$sname.'</a></li>';
			}
			$html .=  '</ul></li>';

		}
		return $html;
	}

	public function getMenu(){

		$menu = [
			'Пользователи' => [
				'Покупатели' => 'admin_client',
				'Партнеры' => 'admin_partner',
				'Поставщики' => 'admin_seller',
			],
			'Услуги' => [
				'Туры' => 'tour',
				'Экскурсии' => 'excursion',
				'Переводчики' => 'translator',
				'Гиды' => 'guide',
				//'Визы' => 'admin',
			],
			'Заявки' => [
				'Заявки' => 'admin_orders',
				'Платежи' => 'admin_payments',
				'Визы' => 'admin_visa',
				'Отчеты' => 'admin_report',
				'Промокоды' => 'admin_promo',
				'Отзывы' => 'admin_feedback',
				'Отзывы+' => 'admin_fakeback',
			],

			'Настройки' => [
				'Подразделы' => 'admin_section',
				'Статьи' => 'admin_cms',
				'Текст и перевод' => 'admin_text',
				'Направления' => 'admin_region',
				'Города' => 'admin_town',
				'Места' => 'admin_sight',
                'Кол-во участников' => 'admin_partcount',
                'Размещение' => 'admin_acmd',
                'Питание' => 'admin_food',
                'Сложность активного тура' => 'admin_difficulty',
                'Коллекции' => 'admin_collection',
                'Категории' => 'admin_category',
                'Тематики' => 'admin_tematics',
                'Страны' => 'admin_country',
				'Языки' => 'admin_lang',
			],
			'Seo' => [
				'Одиночные фильтры' => 'admin_seodata_classifiers',
				'Комбо-фильтры' => 'admin_seodata_combos',
				'Маски' => 'admin_seodata_masks',
				'Настройки' => 'admin_seodata_config'
			],
		];
		if($this->view->auth->user->role == 1){
			$menu['Пользователи']['Сотрудники'] = 'admin_admin';
		}
        $menu['Пользователи']['Подписка'] = 'admin_subscribe';

		return $menu;
	}


}



