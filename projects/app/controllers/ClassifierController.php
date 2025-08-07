<?php
/**
 * Админка - привязка туров/экскурсий к классификаторам
 */

class ClassifierController extends Base_AdminController  {
	public function indexAction() {
		$id = $this->getRequest()->getParam("id");
		$classifierType = $this->getRequest()->getParam("classifier");
		$cl = $this->model()->classifier()->get($classifierType);
		$clMulti = $cl->keywordMulti;
		$this->view->list_url = $this->urlHelper()->url([], 'admin_'.$cl->keyword);
		$this->view->list_title = $cl->name;
		$this->view->item_url = $this->urlHelper()->url(["id" => $id], 'admin_'.$cl->keyword.'_edit');
		$classifierItem = $cl->get($id);
		$this->view->item = $classifierItem;
		$serviceModel = $this->model()->service();
		if (isset($classifierItem->service_type)) {
			$serviceType = $classifierItem->service_type;
		} else {
			$serviceType = $this->getRequest()->getParam("type");
		}
		$this->view->serviceTypeNamePlural = $serviceModel::getTypeNames($serviceType);
		$typedServiceModel = $serviceModel->getServiceModel($serviceType);
		$opt = (object)[];
		$opt->status = 'active';
		$opt->type = $serviceType;
		$services = $typedServiceModel->getList($opt);
		$res = [];
		foreach ($services as $service) {
			$res[]= (object)[
				"id" => $service->id,
				"name" => $service->name,
				"on" => self::hasClassifier($service->$clMulti, $id),
				"url" => "/ru/".$serviceType."/".$service->id
			];
		}
		usort($res, function($a, $b) {
			if ($a->on === $b->on) {
				return $a->name > $b->name ? 1 : -1;
			}
			if ($b->on && !$a->on) {
				return 1;
			}
			if ($a->on && !$b->on) {
				return -1;
			}
			return 0;
		});
		$this->view->services = $res;
		$sm = $this->model()->service()->getServiceModel($serviceType);
		if ($this->getRequest()->isPost()) {
			$checked = $this->getRequest()->on;
			foreach ($services as $srv) {
				$wasOn = self::hasClassifier($srv->$clMulti, $id);
				if ($wasOn && !isset($checked[$srv->id])) {
					$sm->removeFromClassifier($srv->id, $serviceType, $clMulti, $id);
				} elseif (!$wasOn && isset($checked[$srv->id])) {
					$sm->addToClassifier($srv->id, $serviceType, $clMulti, $id);
				}
			}
			$this->redirectTo(
				Zend_Controller_Front::getInstance()->getRouter()->getCurrentRouteName(),
				$this->getRequest()->getParams()
			);
		}
	}

	private static function hasClassifier($valueString, $classifierItemId): bool {
		$cItems = json_decode($valueString);
		foreach ($cItems as $cItemId) {
			if (intval($cItemId) === intval($classifierItemId)) {
				return true;
			}
		}
		return false;
	}
}
