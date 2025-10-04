<?php

use Bitrix\Main\ModuleManager;

class my_breact extends CModule
{
	public $MODULE_ID = 'my.breact';
	public $MODULE_VERSION;
	public $MODULE_VERSION_DATE;
	public $MODULE_NAME;
	public $MODULE_DESCRIPTION;

	public function __construct()
	{
		include __DIR__ . '/version.php';

		if (isset($arModuleVersion['VERSION'], $arModuleVersion['VERSION_DATE'])) {
			$this->MODULE_VERSION = $arModuleVersion['VERSION'];
			$this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
		}

		$this->MODULE_NAME = "Bitrix React";
		$this->MODULE_DESCRIPTION = "Шаблон для react комопнента в экосистеме битрикса";
	}

	public function DoInstall()
	{
		global $USER;

		if (!$USER->IsAdmin()) {
			return;
		}

		ModuleManager::registerModule($this->MODULE_ID);

		/*$this->InstallDB();*/
		$this->InstallFiles();
	}

	public function DoUninstall()
	{
		global $USER;

		if (!$USER->IsAdmin()) {
			return;
		}

		$this->UnInstallFiles();
		/*$this->UnInstallDB();*/

		ModuleManager::unRegisterModule($this->MODULE_ID);
	}

	/* Методы InstallDB() и UnInstallDB() приведены для примера
	public function InstallDB()
	{
		// зарегистрировать зависимости на события модулей
		$eventManager = \Bitrix\Main\EventManager::getInstance();
		$eventManager->registerEventHandler('...');

		// добавить агенты
		\CAgent::AddAgent(...);

		// добавить пользовательские поля
		$userType = new \CUserTypeEntity();
		$userType->Add(...);
	}

	public function UnInstallDB()
	{
		// удалить все зависимости на событиях
		$eventManager = \Bitrix\Main\EventManager::getInstance();
		$eventManager->unRegisterEventHandler('...');

		// агенты можно не удалять, они будут удалены автоматически

		// удалить пользовательские поля
		$userType = new \CUserTypeEntity();
		$userType->Delete(...);
}*/

	public function InstallFiles()
	{
		CopyDirFiles($_SERVER['DOCUMENT_ROOT'] . '/local/modules/' . $this->MODULE_ID . '/install/components', $_SERVER['DOCUMENT_ROOT'] . '/local/components', true, true);
	}

	public function UnInstallFiles()
	{
		DeleteDirFilesEx('/local/components/my');
		return true;
	}
}
?>