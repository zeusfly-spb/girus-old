<?php
/* 
Способы размещения по номерам

*/
class Placement{

	static $PRICE_TOUR = [ 
		0 => 'Место в двухместном номере',
		1 => 'Место в одноместном номере',
		2 => 'Третий взрослый на дополнительной кровати',
		3 => 'Ребёнок с 2 родителями без отдельной кровати',
		4 => 'Ребёнок с 2 родителями на дополнительной кровати',
		5 => 'Ребёнок с одним взрослым на основном месте',
	];
	public static function getPlacements(){
		return self::$PRICE_TOUR;
	}

	static $PRICE_EXCURSION = [ 
		0 => '1 человек',
		1 => '2 человек',
		2 => '3 человека',
		3 => '4 человека',
		4 => '5 человек',
		5 => '6 человек',
		6 => 'неограниченное количество человек',
		7 => 'ребенок до 3 лет',
		8 => 'ребенок от 3 до 14 лет',
	];
	public static function getPriceExcursion(){
		return self::$PRICE_EXCURSION;
	}


	public static function getPriceVariants($service_type){
		if(ServiceModel::isTour($service_type))
			return self::$PRICE_TOUR;
		if(ServiceModel::isExcursion($service_type))
			return self::$PRICE_EXCURSION;
		return  ['Цена'];
	}

}