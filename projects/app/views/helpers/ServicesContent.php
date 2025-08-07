<?php

class Base_View_Helper_ServicesContent extends Zend_View_Helper_Abstract{

	public function servicesContent(){

		return [
			["tours", "tours.png", L('services-tour-header'), L('services-tour-text')],
			["excursions", "excursions.png", L('services-excursion-header'), L('services-excursion-text')],
            ["avia", "flight_tickets.png", L('services-avia-header'), L('services-avia-text')],
            ["hotels", "hotels.png", L('services-hotel-header'), L('services-hotel-text')],
            ["railway", "railway_tickets.png", L('services-railway-header'), L('services-railway-text')],
			["visa", "visas.png", L('services-visa-header'), L('services-visa-text')],

// КРУИЗЫ И КАЛЕНДАРЬ ЦЕН ДЛЯ НОВОГО ДИЗАЙНА
//            ["", "cruises.png", L('services-cruise-header'), L('services-cruise-text')],
//            ["", "price_calendar.png", L('services-price-header'), L('services-price-text')],

			//["extapi", "event.svg", L('services-event-header'), L('services-event-text')],
			//["extapi", "transfer.svg", L('services-transfer-header'), L('services-transfer-text')],
			
			//["guides", "guide.svg", L('services-guide-header'), L('services-guide-text')],
			//["translators", "translator.svg", L('services-translator-header'), L('services-translator-text')],
		];
	}
}
		
