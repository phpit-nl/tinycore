<?php

	$iFunctionId = clsGet::getInt(['function', 'id']);
	$aClass = false;
	$aFunction = false;
	$sHtml = '';

	if(clsModerator::isRole(['S']) && $iFunctionId)
	{
		$sql = "SELECT * FROM `#_manual_functions` WHERE (`record_id` = '" . $iFunctionId . "') LIMIT 1;";
		$aFunction = clsDatabase::getRecord($sql);

		if(!empty($aFunction['class_id']))
		{
			$sql = "SELECT `record_id`, `name` FROM `#_manual_classes` WHERE (`record_id` = '" . $aFunction['class_id'] . "') LIMIT 1;";
			$aClass = clsDatabase::getRecord($sql);
		}
	}


	if($aFunction)
	{
		$sHtml .= '
<h1>' . clsManual::getFunctionHtml($aFunction, $aClass) . '</h1>
<p>Edit the descriptions for this function.</p>';


		$oForm = new clsResourceForm('function-edit', null, $aFunction);

		$oForm->addField([
			'label' => 'Params',
			'name' => 'params',
			'placeholder' => '$sParam = null',
			'required' => false,
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => 'Return',
			'name' => 'return',
			'placeholder' => 'string|false',
			'required' => false,
			'type' => 'textfield_text',
		]);

		$oForm->addField([
			'label' => '',
			'name' => '',
			'required' => false,
			'type' => 'spacer',
		]);

		$oForm->addField([
			'label' => 'Description',
			'name' => 'description',
			'placeholder' => 'Function description',
			'required' => false,
			'type' => 'textarea_text',
		]);

		$oForm->addField([
			'label' => 'Params',
			'name' => 'param_description',
			'placeholder' => 'Parameters description',
			'required' => false,
			'type' => 'textarea_text',
		]);

		$oForm->addField([
			'label' => 'Return values',
			'name' => 'return_description',
			'placeholder' => 'Return value(s) description',
			'required' => false,
			'type' => 'textarea_text',
		]);

		$oForm->addButton([
			'class' => 'web-button background-theme',
			'label' => 'Opslaan',
			'name' => 'button_save',
			'type' => 'submit',
		]);



		if($oForm->isPosted())
		{
			if($oForm->doPost())
			{
				$aFunctionData = $oForm->getQueryValues();

				$sql = "UPDATE `#_manual_functions` SET " . clsDatabase::getQueryValues($aFunctionData) . " WHERE (`record_id` = '" . $aFunction['record_id'] . "') LIMIT 1;";
				clsDatabase::execute($sql);

				$sRedirectUrl = clsUrl::format('/manual/function/detail', ['function' => ['id' => $aFunction['record_id']]]);
				clsUrl::redirect($sRedirectUrl);
			}
		}

		$sHtml .= '
	' . $oForm->toHtml();

		return $sHtml;
	}
	else
	{
		$sRedirectUrl = clsUrl::format('/manual');
		clsUrl::redirect($sRedirectUrl);
	}

