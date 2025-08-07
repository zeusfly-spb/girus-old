<?php
/*

$data = (object)[];
$data->number = '000000';
$data->fio = 'ФИО из личного кабинета';
$data->service = 'подставляем просто тур или экскурсия, и направление';
$data->qty = 'подставляем кол-во дней';
$data->cost = 'подставляем стоимость';




GetStringWidth

*/

class PdfVaucher{



	public static function create( $order, $user, $service){
		$data = (object)[];
		// номер, 6 цифр
		$data->number = sprintf("%06d", $order->id);
		$data->time = $order->ptime;
		// ФИО из личного кабинета
		$data->fio = $user->name;
		// подставляем просто тур или экскурсия, и направление
		$type = mb_convert_case($order->_service_type, MB_CASE_LOWER);
		$info = json_decode($order->service_info);
		$data->service =  $type . ', ' . $info->target . ', ' . $service->_name->{TextModel::DEFAULT_LANG};
		// подставляем кол-во дней
		$qty = 1;
		if($order->service_type == ServiceModel::TOUR)
			$qty = $info->duration + 1;
		$data->qty = $qty;
		// подставляем стоимость
		$data->cost = $order->cost;
		return new PdfVaucher($data);
	}

	public function __construct($data){
		$keys = ['number', 'fio', 'service', 'qty', 'cost'];
		foreach ($keys as $key) 
			if(! isset($data->$key))
				$data->$key = '';

		$date = $this->talkDate($data->time);
		$cost = $this->talkCost($data->cost);
		require_once('tcpdf/tcpdf.php');

		$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
		$this->pdf = $pdf;
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(false);
		//$pdf->setFontSubsetting(true);
		$pdf->AddPage();
		$pdf->SetMargins(0, 0, 0, true);
		$pdf->SetAutoPageBreak(false);
		$this->font(10);

		$conf = Zend_Registry::get('config');
		$path = $conf->path->application.'data/'; 

		// кратинка + слоган
		$img = $path.'logo50.png';
		$pdf->Image($img, 14.164, 10.513, 8.273, 8.484);
		$this->font(10);
		$this->text(27.811, 15.924, 'Get in Russia. Радость открытий.');


		$this->text(149.801, 24.899, "Утверждена приказом");
 		$this->text(147.469, 28.963, "Министерства финансов");
 		$this->text(148.436, 33.027, "Российской Федерации");
 		// табличка
 		$x1 = 144.872;
 		$x2 = 165.622;
 		$x3 = 198.889;
 		$y1 = 54.024;
 		$y2 = 66.483;
 		$y3 = 82.811;
 		$this->line($x1, $y1, $x3, $y1);
 		$this->line($x1, $y2, $x3, $y2);
 		$this->line($x1, $y3, $x3, $y3);
 		$this->line($x1, $y1, $x1, $y3);
 		$this->line($x2, $y1, $x2, $y3);
 		$this->line($x3, $y1, $x3, $y3);

		$x = 146.819;
		$y = 57.496;
		$dy = 4.064;
 		$this->text($x, $y, "Код");
 		$this->text($x, $y += $dy, "формы по");
 		$this->text($x, $y += $dy, "ОКУД");

 		$y = 69.857;

		
 		$this->text($x, $y, "Код вида");
 		$this->text($x, $y += $dy, "услуг по");
 		$this->text($x, $y += $dy, "ОКУН");

		$x = 167.478;
 		$y = 69.857;
 		$this->text($x, $y, "061000,061100");
 		$this->text($x, $y += $dy, "061200, 061300,");
 		$this->text($x, $y += $dy, "061400, 061500,");
 		$this->text($x, $y += $dy, "061700");
 		



		// туроператор
 		$x = 24.306;
 		$y = 53.262; 
 		$dy = 4.064;
		$this->font(10);
		$this->text($x, $y, "Туроператор/Турагент ");
		$this->font(10, true);
		$this->text($x, $y += $dy, "Общество с ограниченной ответственностью \"Рус-Майс\"");
		$this->text($x, $y += $dy, "Юридический адрес организации: 119634, г Москва, ул Шолохова, 10,");
		$this->text($x, $y += $dy, "235");
		$this->text($x, $y += $dy, "Фактический адрес: 127051, г. Москва, ул.Петровка, д.26, стр.2, оф.49");
		$this->text($x, $y += $dy, "ИНН/КПП: 9729262603/ 772901001");
		$this->text($x, $y += $dy, "Реестровый номер РТО 020699");

		// линейки
		$y = 83.043;
		$dy = 87.869 - $y;
		for($i = 0; $i < 7; $i++){
			$this->line(24.271, $y, 138.644, $y);
			$y += $dy;
		}



		$x1 = 22.444;
		$x2 = 198.973;
        $dy = 7.106;

		$y = 127.430;
        $this->font(12, true);
		$this->text(69.524, $y, "ТУРИСТСКАЯ ПУТЕВКА № ".$data->number);

		$this->font(10);
		$this->text(22.444, $y += 8.298, "Заказчик туристского продукта");
        $this->text(74.675, $y, $data->fio);
		$y += 0.682;
		$this->line(69.675, $y, $x2, $y);


		$this->font(7.92);
		$this->text(52.958, $y += 2.704, "(ФИО, данные паспорта, а при его отсутствии - иного документа, удостоверяющего личность");
		$y += 3.853;
		$this->line($x1, $y, $x2, $y);
		$this->text(51.246, $y += 2.667, "в соответствии с законодательством Российской Федерации,  место жительства  - для физ. лица),");
		$y += 8.646;
		$this->line($x1, $y, $x2, $y);
		$this->text(55.482, $y += 2.699, "(ИНН, наименование, адрес (место нахождения), код по ОКПО – для юридического лица)");


		$this->font(10);
		$this->text(22.444, $y += 7.959, "Турист");
		$this->text(37.739, $y, $data->fio);
		$y += 0.657;
		$this->line(33.956, $y, $x2, $y);




		$this->font(7.92);
		$this->text(32.322, $y += 2.729, "ФИО, данные паспорта, а при его отсутствии - иного документа, удостоверяющего личность в соответствии с законодательством");
		$y += 4.601;
		$this->line($x1, $y, $x2, $y);
		$this->text(83.889, $y += 2.765, "Российской Федерации, место жительства)");

		$this->font(12);
		$this->text(22.444, $y += 8.552, "Вид туристского продукта (путешествия)");

		$this->font(10);
//        $data->service = str_repeat('экскурсия, Санкт-Петербург, Разводные мосты Петербурга ', 4);
        // разбиваем на 2 строки
        // разбиваем текст на слова
        $list = explode(' ', $data->service);
        $s1 = $s2 = $str1 = $str2 = '';
        $maxWidth = 98.118;
        while (count($list)) {
            $s1 .=  ' ' . array_shift($list);
            $s2 = implode(' ', $list);
            $w1 = $this->pdf->GetStringWidth($s1);
            if ($w1 < $maxWidth) {
                $str1 = $s1;
                $str2 = $s2;
            }
        }
        $str1 = trim($str1);
        $str2 = trim($str2);
        // выводим первую строку
        $this->text(100.201, $y, $str1);
        $y += 0.425;
        $this->line(98.286, $y, $x2, $y);
        // если что-то осталось, выводим вторую строку
        if ($str2) {
            $this->fitText($str2, [$x1, $x2, $y += 7.552]);
            $y += 0.425;
            $this->line($x1, $y, $x2, $y);
        }

		$this->font(7.92);
		$this->text(100.055, $y += 3.908,"(вид услуги по ОКУН)");

		$this->font(10);
		$this->text(22.444, $y += 4.064, "Единица измерения туристского продукта (путешествия)");
		$this->text(114.299, $y, $data->qty);


		$y += 0.515;
		$this->line(109.483, $y, $x2, $y);
		$this->font(7.92);
		$this->text(103.731, $y += 3.549,"(количество дней на одного человека)");

		$y += 4.832;
		$this->line($x1, $y, $x2, $y);

        $y += 6.513;
        $y_cost1 = $y;
        $this->font(10);
		$this->text(22.444, $y_cost1, "Общая цена туристского продукта");

		$y += 0.593;
		$this->line(75.276, $y, $x2, $y);
		$this->font(7.92);
		$this->text(122.350, $y += 2.794,"(сумма прописью)");


		
		$this->font(10);
		$y += 3.895;
        $y_cost2 = $y;
		$this->text(172.374, $y, "руб.");
		$this->text(190.044, $y, "коп.");
		$this->text(183, $y, "00");

		$y += 0.621;
		$this->line($x1, $y, 172, $y);
		$this->line(179.145, $y, 190, $y);
		$this->line($x1, $y, 172, $y);

		$this->insertCost2($cost, [77.099, $x2, $y_cost1], [$x1, 171, $y_cost2]);
		


		$this->font(10);
		$y += 14.026;
		$this->text(22.444, $y, "Оплачено: наличными денежными средствами ");
		$this->text(172.374, $y, "руб.");
		$this->text(190.044, $y, "коп.");
		
		$y += 0.705;
		$this->line(93.752, $y, 172, $y);
		$this->line(179.145, $y, 190, $y);
		
		$this->font(7.92);
		$this->font(7.92);
		$this->text(122.350, $y += 2.682,"(сумма прописью)");
	


		$this->font(10);
		$y += 3.894;
		$this->text(22.444, $y, "с использованием платежной карты");
		$this->text(172.374, $y, "руб.");
		$this->text(190.044, $y, "коп.");

		
		$this->fitText($cost, [78, 171, $y]);
		$this->text(183, $y, "00");

		$y += 0.693;
		$this->line(77.225, $y, 172, $y);
		$this->line(179.145, $y, 190, $y);


		$this->font(7.92);
		$this->text(122.350, $y += 2.694,"(сумма прописью)");


		$this->font(10);
		$this->text(22.444, $y += 3.895,"Получено лицом, ответственным за совершение операции и правильность ее оформления:");

		$y += 8.749;
		$this->line($x1, $y, 112.553, $y);
		$this->line(117.063, $y, 145.199, $y);
		$this->line(148.770, $y, 175.058, $y);

		$this->font(10);
		$this->text(175.902, $y -= 0.621,"М.П. (штамп)");

		$this->font(7.92);
		$this->text(41.988 , $y += 3.386, "(ФИО, должность)");
		$this->text(128.206 , $y, "(подпись)");
		$this->text(159.054 , $y, "(дата)");

		

		
			
		//$date->month = 'сентября';
		$this->font(10);
		$y += 7.959;
		$this->text( $x1, $y, "Дата осуществления расчета: \"");
		$this->text( 71.103, $y, $date->day);
		$this->text( 76.103, $y, "\"");
		$this->text( 83, $y, $date->month);

		//$this->text(100.002 , $y, "200");
		//$this->text(112.771 , $y, "г." );
		$this->text(100.002 , $y, $date->year. " г.");
		
		$y += 0.716;
		$this->line(68.766, $y, 75.869, $y);
		$this->line(78.174, $y, 99.372, $y);
		//$this->line(106.360, $y, 111.625, $y);
		//$this->line(103.360, $y, 107.625, $y);
		
		$this->font(10, true);
		$this->text(25.972, $y += 7.412, "Настоящий документ является неотъемлемой частью договора о реализации туристского продукта");
		
		
		$y += 4.064;
		$this->text(78.664, $y, "от «");
		$this->text( 87, $y, $date->day);
		$this->text(91.870, $y, "»");
		//$this->text(109.180, $y, "200");
		//$this->text(120.292, $y, "г. №");

		$this->text( 94.5, $y, $date->month);
		$this->text(110.180, $y,  $date->year . " г. №");
		$this->text(129, $y, $data->number);
		

		$y += 0.767;
		$this->line(84.645, $y, 91.791, $y);
		//$this->line(94.218, $y, 108.496, $y);
		$this->line(94.218, $y, 108.9, $y);
		//$this->line(114.568, $y, 120.049, $y);
		$this->line(126.763, $y, 140.986, $y);

		$y += 4.630;
		$this->line($x1, $y, $x2, $y);
		/*
		$this->font(7.92);
		$this->text(22.444 , 284.402, "(Сведения об изготовителе бланка (сокращенное наименование, ИНН, место нахождения, номер заказа и год его выполнения, тираж)");
		*/

		
	}
	private function font($size, $bold = false){
		$name = $bold ? 'timesnewromangras':'timesnewroman';
		$this->pdf->SetFont($name, '', $size);
	}


	// текст,  спозиционированный по началу базовой линии
	private function text($x, $y, $text){
		$pdf = $this->pdf;
		$pdf->setCellMargins(0,0,0,0);
		$pdf->setCellPaddings(0,0,0,0);
		$pdf->Text($x, $y, $text,false, false, true, 0, 0, '', false, '', 0, false, 'L', 'M', false);
		//$pdf->Line($x, $y,$x+100, $y);
	}
	public function line($x1, $y1, $x2, $y2){
		$this->pdf->Line($x1, $y1, $x2, $y2);
	}
	public function out($file){
		$this->pdf->Output($file, 'I');
	}

	private function fitText($cost, array $line){
		// две пустых строки
		list($x1, $x2, $y) =  $line;
		$l = $x2 - $x1;
		
		// определяем длину строки 10 шрифтом
		$font = 10;
		$this->font($font);
		$width = $this->pdf->GetStringWidth($cost);
		while($width > $l && $font > 6){
			$font--;
			$this->font($font);
			$width = $this->pdf->GetStringWidth($cost);
		}
		$this->text($x1 + ($l-$width)/2, $y, $cost);
		
	}


	private function insertCost2($cost, array $line1, array $line2){
		// две пустых строки
		list($x1, $x11, $y1) =  $line1;
		list($x2, $x22, $y2) =  $line2;
		$l1 = $x11 - $x1;
		$l2 = $x22 - $x2;
		
		$str1 = null; 
		$str2 = null;
		$width1 = 0;
		$width2 = 0; 
	
		

		// определяем длину строки 10 шрифтом
		$font = 10;
		$this->font($font);
		$width = $this->pdf->GetStringWidth($cost);
		if($width <= $l2){
			// целиком помещается во второй строке
			$str2 = $cost;
			$width2 = $width;
		}else{
			// разбиваем на 2 строки разными способами
			// разбиваем текст на слова
			$list = explode(' ', $cost);
			// наилучший вариант разбюиения: когда обе строки 
			// влазят целиком и с примерно одинаковымы отступами
			$quality =  -$width;

			$s1 = '';
			while(count($list)){
				$s1 .=  ' '.array_shift($list);
				$s2 = implode(' ', $list);
				$w1 = $this->pdf->GetStringWidth($s1);
				$w2 = $this->pdf->GetStringWidth($s2);
				$q = min($l1 - $w1, $l2 - $w2);
				if($quality < $q){
					$str1 = $s1;
					$str2 = $s2;
					$width1 = $w1;
					$width2 = $w2;
					$quality = $q;
				}
			}
		}
		// выводим строки
		if(! empty($str1)) $this->text($x1 + ($l1-$width1)/2, $y1, $str1);
		if(! empty($str2)) $this->text($x2 + ($l2-$width2)/2, $y2, $str2);
	}

	private function talkDate($iso){
		list($y, $m, $d) = explode('-', substr($iso, 0, 10));
		$months = [
			"января", "февраля", "марта", "апреля", "мая", "июня", 
			"июля", "августа", "сентября", "октября", "ноября", "декабря"
		];
		return (object)[
			'year'=> $y,
			'month'=> $months[intval($m) - 1],
			'day'=> intval($d)
		];
	}


	private function talkCost($val){
		$val = intval($val);
//        $val = 1234567890;
		if($val < 1) return '-';

		$digits = [
			[[""       ,""     ],"десять "      ,""           ,""         ],
			[["один "  ,"одна "  ],"одиннадцать " ,"десять "     ,"сто "      ],
			[["два "   ,"две "   ],"двенадцать "  ,"двадцать "   ,"двести "   ],
			[["три "   ,"три "   ],"тринадцать "  ,"тридцать "   ,"триста "   ],
			[["четыре ","четыре "],"четырнадцать ","сорок "      ,"четыреста "],
			[["пять "  ,"пять "  ],"пятнадцать "  ,"пятьдесят "  ,"пятьсот "  ],
			[["шесть " ,"шесть " ],"шестнадцать " ,"шестьдесят " ,"шестьсот " ],
			[["семь "  ,"семь "  ],"семнадцать "  ,"семьдесят "  ,"семьсот "  ],
			[["восемь ","восемь "],"восемнадцать ","восемьдесят ","восемьсот "],
			[["девять ","девять "],"девятнадцать ","девяносто "  ,"девятьсот "]
		];
		$units = [
			[0, ""          ,""           ,""               ],
			[1, "тысяча "     ,"тысячи "      ,"тысяч "        ],
			[0, "миллион "    ,"миллиона "    ,"миллионов "    ],
			[0, "миллиард "   ,"миллиарда "   ,"миллиардов "   ],
			[0, "триллион "   ,"триллиона "   ,"триллионов "   ],
			[0, "квадриллион ","квадриллиона ","квадриллионов "],
			[0, "квинтиллион ","квинтиллиона ","квинтиллионов "] 
		];
		
		$number = '';
		while($val){
			$v = $val % 1000;
			$val  = intdiv($val - $v, 1000);
			$unit = array_shift($units); 
			if($v){
				list($sex, $u1, $u2, $u5) = $unit;
				$unit = $u5;
				$str = '';
				if($v >= 100){
					$str .= $digits[intdiv($v , 100)][3]; 
					$v = $v % 100;
				}
				if($v >= 20){
					$str .= $digits[intdiv($v, 10)][2]; 
					$v = $v % 10;
				}
				
				if($v >= 10){
					$str .= $digits[$v-10][1]; 
				}else if($v >= 1){
					$str .= $digits[$v][0][$sex];
					if($v == 1) $unit = $u1;
					else if($v < 5) $unit = $u2;
					else $unit = $u5;
				}
				$number = $str . $unit  . $number;
				
			}	
			
		}

		return trim($number);
	}


}

