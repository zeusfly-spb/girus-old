<?php
/**
* Доступ к модели
*/

class Model{

	//  синглтон
	static private $instance = NULL;

	static function getInstance(){
		if(! isset(self::$instance)){
			$c = __CLASS__;
			self::$instance = new $c;
		}
		return self::$instance;
	}

	//  кеш моделей
	private  $model = array();
	private function getModel($class){
		if(! array_key_exists($class, $this->model))
			$this->model[$class] = new $class;
		return $this->model[$class];
	}

	public function db(){
		return Zend_Registry::get('db');
	}
	public function sphinxdb(){
		return Zend_Registry::get('sphinx');
	}

	public function id(){
		return $this->getModel('IdModel');
	}

    /**
     * @return MediaModel
     */
    public function media(){
		return $this->getModel('MediaModel');
	}

    /**
     * @return EventModel
     */
	public function event(){
		return $this->getModel('EventModel');
	}

    /**
     * @return EmailModel
     */
    public function email(){
		return $this->getModel('EmailModel');
	}

    /**
     * @return TemplateModel
     */
	public function template(){
		return $this->getModel('TemplateModel');
	}



	public function token(){
		return $this->getModel('TokenModel');
	}
	public function authClient(){
		return $this->getModel('AuthClientModel');
	}
	public function authSeller(){
		return $this->getModel('AuthSellerModel');
	}
	public function authPartner(){
		return $this->getModel('AuthPartnerModel');
	}

	public function admin(){
		return $this->getModel('AdminModel');
	}

    /**
     * @return UserModel
     */
	public function user(){
		return $this->getModel('UserModel');
	}


    /**
     * @return ServiceModel
     */
	public function service(){
		return $this->getModel('ServiceModel');
	}

    /**
     * @return SearchModel
     */
    public function search(){
		return $this->getModel('SearchModel');
	}


    /**
     * @return SphinxModel
     */
    public function sphinx(){
		return $this->getModel('SphinxModel');
	}


    /**
     * @return TourModel
     */
    public function tour(){
		return $this->getModel('TourModel');
	}
	public function escort(){
		return $this->getModel('EscortModel');
	}

	public function offer(){
		return $this->getModel('OfferModel');
	}

    /**
     * @return OrderModel
     */
    public function order(){
		return $this->getModel('OrderModel');
	}
	public function payment(){
		return $this->getModel('PaymentTinkoffModel');
//		return $this->getModel('PaymentYandexModel');

	}
	public function visa(){
		return $this->getModel('VisaModel');
	}
	public function orderMsg(){
		return $this->getModel('OrderMsgModel');
	}

	// справочники
	public function country(){
		return $this->getModel('CountryModel');
	}
	public function town(){
		return $this->getModel('TownModel');
	}
	public function food(){
		return $this->getModel('FoodModel');
	}
    public function partcount(){
        return $this->getModel('PartcountModel');
    }
    public function acmd(){
        return $this->getModel('AcmdModel');
    }
    public function difficulty(){
        return $this->getModel('DifficultyModel');
    }
    public function collection(){
        return $this->getModel('CollectionModel');
    }
    public function category(){
        return $this->getModel('CategoryModel');
    }
    public function tematics(){
        return $this->getModel('TematicsModel');
    }
	public function star(){
		return $this->getModel('StarModel');
	}
	public function lang(){
		return $this->getModel('LangModel');
	}
	public function region(){
		return $this->getModel('RegionModel');
	}
	public function quarter() {
		return $this->getModel('QuarterModel');
	}
	public function transfer() {
		return $this->getModel('TransferModel');
	}
	public function month() {
		return $this->getModel('MonthModel');
	}
	public function classifier(): ClassifierModel {
		return $this->getModel('ClassifierModel');
	}

    /**
     * @return TargetModel
     */
    public function target(){
		return $this->getModel('TargetModel');
	}
	public function sight(){
		return $this->getModel('SightModel');
	}

	public function feedback(){
		return $this->getModel('FeedbackModel');
	}
	public function fakeback(){
		return $this->getModel('FakebackModel');
	}
	public function msg(){
		return $this->getModel('MsgModel');
	}

	public function report(){
		return $this->getModel('ReportModel');
	}
	public function course(){
		return $this->getModel('CourseModel');
	}
	public function promo(){
		return $this->getModel('PromoModel');
	}

	public function text(){
		return $this->getModel('TextModel');
	}

    /**
     * @return CmsModel
     */
	public function cms(){
		return $this->getModel('CmsModel');
	}

    /**
     * @return SectionModel
     */
	public function section(){
		return $this->getModel('SectionModel');
	}

    public function hotel(){
        return $this->getModel('HotelModel');
    }

	public function etg(){
		return $this->getModel('EtgModel');
	}
	public function etgBooking(){
		return $this->getModel('EtgBookingModel');
	}

    public function subscribe(){
        return $this->getModel('SubscribeModel');
    }

    public function seoSearch(){
        return $this->getModel('SeoSearchModel');
    }

	public function seoData(): SeoDataModel {
		return $this->getModel('SeoDataModel');
	}

	public function orderService(){
        return $this->getModel('OrderServiceModel');
    }





}

//$db->getProfiler()->setEnabled(true);
//Zend_Debug::dump($db->getProfiler()->getLastQueryProfile()->getQuery());
//Zend_Debug::dump($db->getProfiler()->getLastQueryProfile()->getQueryParams());
//$db->getProfiler()->setEnabled(false);
//echo $rowcount; die();
