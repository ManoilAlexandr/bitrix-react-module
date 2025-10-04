<?php

namespace My\Breact\Controller;

use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Engine\ActionFilter;

class Api extends Controller
{
	/**
	 * Настройка фильтров для действий
	 *
	 * @return array
	 */
	protected function getDefaultPreFilters()
	{
		return [
			new ActionFilter\Authentication(),
			new ActionFilter\HttpMethod([
				ActionFilter\HttpMethod::METHOD_GET,
			])
		];
	}

	/**
	 * Действие по умолчанию
	 *
	 * @return array
	 */
	public function getDataAction()
	{

		return ['liked' => false,];
	}
}