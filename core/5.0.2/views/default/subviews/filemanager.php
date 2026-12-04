<?php

	oMediaFolder::doInstall();
	oMediaFile::doInstall();

	$iFolderId = clsGet::getId(['filemanager', 'folder']);
	$sFilemanagerElement = clsGet::getText(['filemanager', 'element']);
	$sFilemanagerType = clsGet::getSlug(['filemanager', 'type']);
	$sFilemanagerValue = clsGet::getText(['filemanager', 'value']);
	$iRootFolderId = 0;

	if(empty($_SESSION['filemanager']))
	{
		$_SESSION['filemanager'] = [
			'search' => '',
			'folder_id' => null,
		];
	}

	if(empty($iFolderId) && $sFilemanagerValue)
	{
		if(clsString::startsWith($sFilemanagerValue, '/data/'))
		{
			$sFilemanagerValue = ROOT_URL . $sFilemanagerValue;
		}

		// AutoDetect selected folder
		if($oMediaFile = oMediaFile::getResourceByUrl($sFilemanagerValue))
		{
			$iFolderId = $oMediaFile->s('folder_id');
		}
	}

	if(empty($iFolderId))
	{
		$iFolderId = $iRootFolderId;
	}

	$iParentFolderId = 0;
	$sManagerUrl = clsUrl::format('/filemanager', ['filemanager' => ['element' => $sFilemanagerElement, 'type' => $sFilemanagerType]]);
	$sScanUrl = clsUrl::format('/filemanager-scan', ['filemanager' => ['element' => $sFilemanagerElement, 'type' => $sFilemanagerType]]);
	$sSearchUrl = clsUrl::format('/filemanager-search', ['filemanager' => ['element' => $sFilemanagerElement, 'type' => $sFilemanagerType]]);
	$sMediaHtml = '';

	$aFolderOptions = oMediaFolder::getFolderTreeOptions();

	if(!$iRootFolderId)
	{
		array_unshift($aFolderOptions, ['label' => '-', 'value' => '0']);
	}

	if($oSelectedFolder = oMediaFolder::getResourceById($iFolderId))
	{
		$iParentFolderId = $oSelectedFolder->getRecordParentId();
		$aFolders = $oSelectedFolder->getFolders();
		$aFiles = $oSelectedFolder->getFiles();
	}
	else
	{
		$aFolders = oMediaFolder::getRootFolders();
		$aFiles = oMediaFolder::getRootFiles();
	}

	foreach($aFolders as $i => $oFolder)
	{
		$sMediaHtml .= '<div class="tile tile-folder" onclick="javascript: selectFolder(' . $oFolder->getId() . ');" title="' . h('Filemanager', [], 'filemanager') . ': ' . $oFolder->getFolderPath(true) . '"><div class="label">' . clsString::escapeHtml($oFolder->s('title')) . '</div></div>';
	}

	foreach($aFiles as $i => $oFile)
	{
		$bSelectable = ($sFilemanagerElement && $oFile->isType($sFilemanagerType));

		if($oFile->isImage())
		{
			$sImageUrl = $oFile->getSourceUrl();
			$sMediaHtml .= '<div class="tile tile-image extension extension-' . $oFile->getExtension() . '" onclick="javascript: setPreview(' . clsString::escapeHtml((clsArray::toJson($oFile->getPreviewData()))) . ');" title="' . clsString::escapeHtml($oFile->s('title')) . ' (' . ($oFile->getExtension(true) ?: '??') . ')"><div class="background-image background-image-cover" style="--background-image: url(\'' . clsString::escapeHtml($sImageUrl) . '\');"></div><div class="label">' . clsString::escapeHtml($oFile->s('title')) . '</div>' . ($bSelectable ? '<div class="select-icon" onclick="javascript: selectFile(' . clsString::escapeHtml((clsArray::toJson($oFile->getPreviewData()))) . ');" title="' . h('Select this image.', null, 'filemanager') . '"></div>' : '') . '</div>';
		}
		elseif($oFile->isDocument())
		{
			$sMediaHtml .= '<div class="tile tile-document extension extension-' . $oFile->getExtension() . '" onclick="javascript: setPreview(' . clsString::escapeHtml((clsArray::toJson($oFile->getPreviewData()))) . ');" title="' . clsString::escapeHtml($oFile->s('title')) . ' (' . ($oFile->getExtension(true) ?: '??') . ')"><div class="label">' . clsString::escapeHtml($oFile->s('title')) . '</div>' . ($bSelectable ? '<div class="select-icon" onclick="javascript: selectFile(' . clsString::escapeHtml((clsArray::toJson($oFile->getPreviewData()))) . ');" title="' . h('Select this document.', null, 'filemanager') . '"></div>' : '') . '</div>';
		}
		else
		{
			$sMediaHtml .= '<div class="tile tile-file extension extension-' . $oFile->getExtension() . '" onclick="javascript: setPreview(' . clsString::escapeHtml((clsArray::toJson($oFile->getPreviewData()))) . ');" title="' . clsString::escapeHtml($oFile->s('title')) . ' (' . ($oFile->getExtension(true) ?: '??') . ')"><div class="label">' . clsString::escapeHtml($oFile->s('title')) . '</div>' . ($bSelectable ? '<div class="select-icon" onclick="javascript: selectFile(' . clsString::escapeHtml((clsArray::toJson($oFile->getPreviewData()))) . ');" title="' . h('Select this file.', null, 'filemanager') . '"></div>' : '') . '</div>';
		}
	}

	$sSystemMessages = clsUser::getMessagesHtml();


	$sHtml = '
<div class="filemanager">
	<div class="menu">
		<div class="path"><select name="folder" onchange="javascript: selectFolder(this.value);">' . clsResourceField::getSelectOptions($aFolderOptions, $iFolderId) . '</select></div>
		<div class="nav">';

	if($oSelectedFolder)
	{
		if($iRootFolderId != $iFolderId)
		{
			$sHtml .= '<div class="icon"' . fa('fa-arrow-up', 40) . ' onclick="javascript: selectFolder(' . $iParentFolderId . ');" title="' . h('Parent folder', null, 'filemanager') . '"></div>';
		}

		$sHtml .= '<div class="icon"' . fa('fa-folder-plus', 40) . ' onclick="javascript: createFolder(' . $iFolderId . ');" title="' . h('Add folder(s)', null, 'filemanager') . '"></div>';
		$sHtml .= '<div class="icon"' . fa('fa-file-medical', 40) . ' onclick="javascript: uploadFiles(' . $iFolderId . ');" title="' . h('Add file(s)', null, 'filemanager') . '"></div>';

		if($iFolderId && is_one($oSelectedFolder->getRecordStatus()))
		{
			$sHtml .= '<div class="icon"' . fa('fa-edit', 40) . ' onclick="javascript: editFolder(' . $iFolderId . ');" title="' . h('Edit folder', null, 'filemanager') . '"></div>';
		}
	}
	else
	{
		// $sHtml .= '<div class="icon"' . fa('fa-arrow-up', 40) . ' onclick="javascript: selectFolder(' . $iParentFolderId . ');" title="' . h('Parent folder', null, 'filemanager') . '"></div>';
		$sHtml .= '<div class="icon"' . fa('fa-folder-plus', 40) . ' onclick="javascript: createFolder(' . $iFolderId . ');" title="' . h('Add folder(s)', null, 'filemanager') . '"></div>';
	}

	if(clsUser::isRole('S'))
	{
		$sHtml .= '<div class="icon"' . fa('fa-sync-alt', 40) . ' onclick="javascript: scanFolder(' . $iFolderId . ');" title="' . h('Scan folders', null, 'filemanager') . '"></div>';
	}

	// $sHtml .= '<div class="icon"' . fa('fa-search', 40) . ' onclick="javascript: searchFolder(' . $iFolderId . ');" title="' . h('Search folder(s)', null, 'filemanager') . '"></div>';

	$sHtml .= '</div>
		<div class="search"><input class="textfield textfield-text textfield-search" id="filemanager-search" onkeyup="javascript: searchFolder(this, event, ' . $iFolderId . ', true);" placeholder="' . h('Search for files', [], 'filemanager') . '.." type="text" value="' . clsString::escapeHtml($_SESSION['filemanager']['search'] ?: '') . '"><button class="web-button button-icon"' . fa('fa-search', 30) . ' onclick="javascript: searchFolder(this, event, ' . $iFolderId . ');"></button></div>
		<div class="source" title="' . h('Source', null, 'filemanager') . '">' . clsString::escapeHtml($oSelectedFolder ? $oSelectedFolder->getSourcePath(true) : '/data') . '/</div>
	</div>
	<div class="media">
		<div class="tiles" id="filemanager-tiles">' . $sMediaHtml . '</div>
		<div class="preview"><i>Klik op een bestand voor meer informatie..</i></div>
	</div>
	<div class="filemanager-upload" id="filemanager-upload">
		<div class="content" style="padding: 10px;">
			<div class="bulkuploader">
				<form method="post" action="' . ROOT_URL . '/index.php?core[view]=filemanager-upload&amp;filemanager[folder]=' . $iFolderId . '" enctype="multipart/form-data" novalidate="novalidate" class="bulkuploader-form" name="bulkuploader">
					<input type="hidden" name="form" value="bulkuploader">
					<div style="padding: 00px 0px 20px 0px;"><select id="bulkuploader-resize" style="height: 30px; text-align: center;"><option value="800">Afbeeldingen verkleinen tot maximaal 800x800 pixels</option><option value="1600">Afbeeldingen verkleinen tot maximaal 1600x1600 pixels</option><option value="2400">Afbeeldingen verkleinen tot maximaal 2400x2400 pixels</option><option value="3200">Afbeeldingen verkleinen tot maximaal 3200x3200 pixels</option><option value="0">Afbeeldingen niet verkleinen</option></select></div>
					<label for="bulkuploader"><svg class="bulkuploader-form-icon" xmlns="http://www.w3.org/2000/svg" width="50" height="43" viewBox="0 0 50 43"><path d="M48.4 26.5c-.9 0-1.7.7-1.7 1.7v11.6h-43.3v-11.6c0-.9-.7-1.7-1.7-1.7s-1.7.7-1.7 1.7v13.2c0 .9.7 1.7 1.7 1.7h46.7c.9 0 1.7-.7 1.7-1.7v-13.2c0-1-.7-1.7-1.7-1.7zm-24.5 6.1c.3.3.8.5 1.2.5.4 0 .9-.2 1.2-.5l10-11.6c.7-.7.7-1.7 0-2.4s-1.7-.7-2.4 0l-7.1 8.3v-25.3c0-.9-.7-1.7-1.7-1.7s-1.7.7-1.7 1.7v25.3l-7.1-8.3c-.7-.7-1.7-.7-2.4 0s-.7 1.7 0 2.4l10 11.6z"></svg></label>
					<div class="bulkuploader-form-input">
						<input type="file" name="bulkuploader[]" id="bulkuploader" class="bulkuploader-form-file" data-multiple-caption="{count} bestanden geselecteerd" multiple="multiple">
						<label for="bulkuploader" style="font-size: 150%; line-height: 30px;"><strong>Kies een bestand</strong><br><span class="bulkuploader-form-dragndrop"> of sleep bestanden in dit vak</span></label>
						<button type="submit" class="bulkuploader-form-button">Uploaden</button>
					</div>
					<div class="bulkuploader-form-uploading">Bestanden worden geupload&hellip;</div>
					<div class="bulkuploader-form-success">Bestanden zijn geupload <br><a href="' . clsString::escapeHtml(SELF_URL) . '" class="bulkuploader-form-restart" role="button">Meer bestanden uploaden?</a></div>
					<div class="bulkuploader-form-error">Fout bij het uploaden<br><span></span> <br><a href="' . clsString::escapeHtml(SELF_URL) . '" class="bulkuploader-form-restart" role="button">Probeer het opnieuw!</a></div>
				</form>
			</div>
		</div>
	</div>';

	if(!empty($sSystemMessages))
	{
		$sHtml .= '
	<div class="system-messages" style="padding-left: var(--layout-spacing); padding-right: var(--layout-spacing);">
' . clsHtml::addTabs($sSystemMessages, 6) . '
		<div class="system-messages-close"><button class="web-button" onclick="javascript: jQuery(this).closest(\'.system-messages\').remove();">' . h('Close') . '</button></div>
	</div>';
	}

	$sHtml .= '
</div>';



	$sJavascript = "

var DEBUG_MODE = 0; //" . DEBUG_MODE . ";

function createFolder(iFolderId)
{
	console.log('Create subfolder: ' + iFolderId);

	let sTitle = '" . clsString::escapeQuotes(h('Add Folder', null, 'filemanager')) . "';
	let sContent = '<div class=\"resourceform\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"5\">';
	sContent += '<tr><td width=\"80\"><b>Name</b></td><td><input id=\"folder-name\" maxlength=\"100\" onkeydown=\"javascript: if((event.keyCode == 11) || (event.keyCode == 13)) { _createFolder(' + iFolderId + '); }\" placeholder=\"Folder Name\" type=\"text\" value=\"\"></td></tr>';
	sContent += '<tr><td></td><td><button class=\"web-button background-theme\" onclick=\"javascript: _createFolder(' + iFolderId + ');\">" . h('Add') . "</button></td></tr>';
	sContent += '</table><div>';

	setInlinePopup(sTitle, sContent, true);
	jQuery('#folder-name').focus();
}

function _createFolder(iFolderId)
{
	let sFolderName = jQuery('#folder-name').val();
	let sPostUrl = '" . ROOT_URL . "/filemanager/folder/add';
	let oPostData = { folder_parent: iFolderId, folder_name: sFolderName };

	if(sFolderName && sFolderName.match(/^([a-zA-Z0-9'\-\.\s]+)$/))
	{
		let oRequestData = { folder_id: iFolderId, folder_name: sFolderName };
		JS_WEBSITE.postData(sPostUrl, oPostData);
	}
	else
	{
		alert('Please submit a valid folder name.');
	}
}

function deleteFile(oFile)
{
	let sPostUrl = '" . ROOT_URL . "/filemanager/file/delete';
	let oPostData = { file_id: oFile.id };

	if(confirm('Weet u zeker dat u dit bestand wilt verwijderen?'))
	{
		JS_WEBSITE.postData(sPostUrl, oPostData);
	}
}

function editFile(oFile)
{
	console.log('Edit file: ' + oFile.id);
	console.log(oFile);

	let sTitle = '" . clsString::escapeQuotes(h('Edit File', null, 'filemanager')) . "';
	let sContent = '<div class=\"resourceform\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"5\" width=\"100%\">';
	sContent += '<tr><td><b>" . h('File Location', null, 'filemanager') . "</b></td><td colspan=\"2\"><select class=\"select select-single\" id=\"file-parent\">" . clsString::escapeQuotes(clsResourceField::getSelectOptions($aFolderOptions)) . "</select></td><td width=\"40\">&nbsp;</td></tr>';
	sContent += '<tr><td width=\"160\"><b>" . h('Filename') . "</b><em style=\"color: #FF0000;\">*</em></td><td><input class=\"textfield textfield-text\" id=\"file-title\" maxlength=\"100\" onkeydown=\"javascript: if((event.keyCode == 11) || (event.keyCode == 13)) { _editFile(' + JS_WEBSITE.escapeHtml(JSON.stringify(oFile)) + '); }\" type=\"text\" value=\"' + JS_WEBSITE.escapeHtml(oFile.title) + '\"></td><td width=\"45\"><i>.' + oFile.extension + '</i></td><td>&nbsp;</td></tr>';
	sContent += '<tr><td><b>" . h('Source') . "</b></td><td colspan=\"2\"><div style=\"color: #999999; line-height: 30px; padding: 0px 5px 0px 10px;\">' + oFile.source + '</div></td><td>&nbsp;</td></tr>';
	sContent += '<tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
	sContent += '<tr><td><b>" . h('Description') . "</b></td><td colspan=\"2\"><input class=\"textfield textfield-text\" id=\"file-description\" maxlength=\"255\" placeholder=\"" . clsString::escapeQuotes(h('Description')) . "..\" onkeydown=\"javascript: if((event.keyCode == 11) || (event.keyCode == 13)) { _editFile(' + JS_WEBSITE.escapeHtml(JSON.stringify(oFile)) + '); }\" type=\"text\" value=\"' + JS_WEBSITE.escapeHtml(oFile.description) + '\"></td><td>&nbsp;</td></tr>';
	sContent += '<tr><td><b>" . h('Keywords') . "</b></td><td colspan=\"2\"><input class=\"textfield textfield-text\" id=\"file-keywords\" maxlength=\"100\" placeholder=\"" . clsString::escapeQuotes(h('Keyword, Keyword, Keyword', null, 'filemanager')) . "..\" onkeydown=\"javascript: if((event.keyCode == 11) || (event.keyCode == 13)) { _editFile(' + JS_WEBSITE.escapeHtml(JSON.stringify(oFile)) + '); }\" type=\"text\" value=\"' + JS_WEBSITE.escapeHtml(oFile.keywords ? oFile.keywords.join(', ') : '') + '\"></td><td>&nbsp;</td></tr>';
	sContent += '<tr><td><b>" . h('Date') . "</b></td><td colspan=\"2\"><input class=\"textfield textfield-text\" id=\"file-date\" maxlength=\"10\" type=\"date\" value=\"' + JS_WEBSITE.escapeHtml(oFile.date) + '\"></td><td>&nbsp;</td></tr>';

	if(oFile.type == 'image')
	{
		sContent += '<tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
		sContent += '<tr><td><b>" . h('Location', null, 'filemanager') . "</b></td><td colspan=\"2\"><input class=\"textfield textfield-text\" id=\"file-location\" maxlength=\"100\" placeholder=\"" . h('Streetname, Postalcode, City, Country', null, 'filemanager') . "\" onkeydown=\"javascript: if((event.keyCode == 11) || (event.keyCode == 13)) { _editFile(' + JS_WEBSITE.escapeHtml(JSON.stringify(oFile)) + '); }\" type=\"text\" value=\"' + JS_WEBSITE.escapeHtml(oFile.location) + '\"></td><td>&nbsp;</td></tr>';
		sContent += '<tr><td><b>" . h('Latitude / Longitude', null, 'filemanager') . "</b></td><td colspan=\"2\"><input class=\"textfield textfield-text\" id=\"file-latlng-lat\" maxlength=\"20\" placeholder=\"52.7115991\" style=\"display: inline-block; width: 100px;\" type=\"text\" value=\"' + JS_WEBSITE.escapeHtml(oFile.latlng ? oFile.latlng[0] : '') + '\"><input class=\"textfield textfield-text\" id=\"file-latlng-lng\" maxlength=\"20\" placeholder=\"6.1577881\" style=\"display: inline-block; margin-left: 5px; width: 100px;\" type=\"text\" value=\"' + JS_WEBSITE.escapeHtml(oFile.latlng ? oFile.latlng[1] : '') + '\"></td><td>&nbsp;</td></tr>';
	}

	sContent += '<tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
	sContent += '<tr><td><b>SEO " . h('Filename') . "</b></td><td><input class=\"textfield textfield-text\" id=\"file-seo-name\" maxlength=\"100\" onkeydown=\"javascript: if((event.keyCode == 11) || (event.keyCode == 13)) { _editFile(' + JS_WEBSITE.escapeHtml(JSON.stringify(oFile)) + '); }\" type=\"text\" value=\"' + JS_WEBSITE.escapeHtml(oFile.seo_name) + '\"></td><td><i>.' + oFile.extension + '</i></td><td onclick=\"javascript: jQuery(\'#file-seo-name\').val(jQuery(\'#file-title\').val());\" " . fa('fa-caret-square-left', 40) . " style=\"padding-left: 0px;\" title=\"" . h('Copy filename into SEO filename', [], 'filemanager') . "\" width=\"40\"></td></tr>';
	sContent += '<tr><td><b>SEO " . h('Title') . "</b></td><td colspan=\"2\"><input class=\"textfield textfield-text\" id=\"file-seo-title\" maxlength=\"100\" onkeydown=\"javascript: if((event.keyCode == 11) || (event.keyCode == 13)) { _editFile(' + JS_WEBSITE.escapeHtml(JSON.stringify(oFile)) + '); }\" type=\"text\" value=\"' + JS_WEBSITE.escapeHtml(oFile.seo_title) + '\"></td><td onclick=\"javascript: jQuery(\'#file-seo-title\').val(jQuery(\'#file-seo-name\').val());\" " . fa('fa-caret-square-left', 40) . " style=\"padding-left: 0px;\" title=\"" . h('Copy SEO filename into SEO title', [], 'filemanager') . "\" width=\"40\"></td></tr>';

	if(oFile.type == 'image')
	{
		sContent += '<tr><td><b>SEO " . h('Description') . "</b> <i>(Alt)</i></td><td colspan=\"2\"><input class=\"textfield textfield-text\" id=\"file-seo-description\" maxlength=\"400\" onkeydown=\"javascript: if((event.keyCode == 11) || (event.keyCode == 13)) { _editFile(' + JS_WEBSITE.escapeHtml(JSON.stringify(oFile)) + '); }\" placeholder=\"" . clsString::escapeQuotes(h('Description, ALT text')) . "..\" type=\"text\" value=\"' + JS_WEBSITE.escapeHtml(oFile.seo_description) + '\"></td><td onclick=\"javascript: jQuery(\'#file-seo-description\').val(jQuery(\'#file-seo-title\').val());\" " . fa('fa-caret-square-left', 40) . " style=\"padding-left: 0px;\" title=\"" . h('Copy SEO title into SEO desciption', [], 'filemanager') . "\" width=\"40\"></td></tr>';

		// sContent += '<tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
		// sContent += '<tr><td><b>" . h('Resize image', null, 'filemanager') . "</b></td><td colspan=\"2\"><input class=\"textfield textfield-text\" id=\"file-resize-width\" maxlength=\"20\" placeholder=\"Max. width\" style=\"display: inline-block; width: 100px;\" type=\"text\" value=\"\"><input class=\"textfield textfield-text\" id=\"file-resize-height\" maxlength=\"20\" placeholder=\"Max. height\" style=\"display: inline-block; margin-left: 5px; width: 100px;\" type=\"text\" value=\"\"></td><td>&nbsp;</td></tr>';
	}

	sContent += '<tr><td></td><td colspan=\"2\"><button class=\"web-button background-theme\" onclick=\"javascript: _editFile(' + JS_WEBSITE.escapeHtml(JSON.stringify(oFile)) + ');\">" . h('Update') . "</button></td><td>&nbsp;</td></tr>';
	sContent += '</table><div>';

	setInlinePopup(sTitle, sContent, true);
	jQuery('#file-parent').val(oFile.folder_id);
	jQuery('#file-name').focus();
}

function _editFile(oFile)
{
	let sFileParent = jQuery('#file-parent').val();
	let sFileTitle = jQuery('#file-title').val();

	let sFileDescription = jQuery('#file-description').val();
	let sFileKeywords = jQuery('#file-keywords').val();

	let oFileLatLng = [jQuery('#file-latlng-lat').val(), jQuery('#file-latlng-lng').val()];
	let sFileLocation = jQuery('#file-location').val();
	let sFileDate = jQuery('#file-date').val();

	let sSeoName = jQuery('#file-seo-name').val();
	let sSeoTitle = jQuery('#file-seo-title').val();
	let sSeoDescription = jQuery('#file-seo-description').val();

	let sPostUrl = '" . ROOT_URL . "/filemanager/file/edit';
	let oPostData = { file_id: oFile.id, file_parent: sFileParent, file_title: sFileTitle, file_description: sFileDescription, file_keywords: sFileKeywords, file_date: sFileDate, file_latlng: oFileLatLng, file_location: sFileLocation, seo_name: sSeoName, seo_title: sSeoTitle, seo_description: sSeoDescription };

	if(sFileTitle && sFileTitle.match(/^([a-zA-Z0-9'\-\.\s]+)$/))
	{
		JS_WEBSITE.postData(sPostUrl, oPostData);
	}
	else
	{
		alert('Please submit a valid file name.');
	}
}

function editFolder(iFolderId)
{
	console.log('Edit folder: ' + iFolderId);

	let sTitle = '" . clsString::escapeQuotes(h('Edit Folder', null, 'filemanager')) . "';
	let sContent = '<div class=\"resourceform\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"5\" width=\"100%\">';
	sContent += '<tr><td width=\"160\"><b>" . h('Folder Location', null, 'filemanager') . "</b></td><td><select class=\"select select-single\" id=\"folder-parent\">" . clsString::escapeQuotes(clsResourceField::getSelectOptions($aFolderOptions, $oSelectedFolder?->s('record_parent'))) . "</select></td></tr>';
	sContent += '<tr><td><b>" . h('Name') . "</b></td><td><input class=\"textfield textfield-text\" id=\"folder-name\" maxlength=\"100\" placeholder=\"Folder Name\" onkeydown=\"javascript: if((event.keyCode == 11) || (event.keyCode == 13)) { _editFolder(' + iFolderId + '); }\" type=\"text\" value=\"" . clsString::escapeJavascript($oSelectedFolder?->s('title')) . "\"></td></tr>';
	sContent += '<tr><td></td><td><button class=\"web-button background-theme\" onclick=\"javascript: _editFolder(' + iFolderId + ');\">" . h('Update') . "</button></td></tr>';
	sContent += '</table><div>';

	setInlinePopup(sTitle, sContent, true);
	jQuery('#folder-name').focus();
}

function _editFolder(iFolderId)
{
	let sFolderName = jQuery('#folder-name').val();
	let iFolderParentId = jQuery('#folder-parent').val();
	let sPostUrl = '" . ROOT_URL . "/filemanager/folder/edit';
	let oPostData = { folder_id: iFolderId, folder_name: sFolderName, folder_parent: iFolderParentId };

	if(sFolderName && sFolderName.match(/^([a-zA-Z0-9'\-\.\s]+)$/))
	{
		JS_WEBSITE.postData(sPostUrl, oPostData);
	}
	else
	{
		alert('Please submit a valid folder name.');
	}
}

function openFile(oFile)
{
	console.log(oFile.seo_url);
	window.open(oFile.seo_url);
}

function scanFolder(iFolderId)
{
	console.log('Scan folder: ' + iFolderId);

	if(confirm('" . clsString::escapeJavascript(t('Are you sure you want to scan the folder "{0}" for new files? New files will be added to the current folder.', ['/data/media/'], 'filemanager')) . "'))
	{
		document.location.href = '" . $sScanUrl . "&filemanager[folder]=' + iFolderId;
	}
}

function searchFolder(oElement, oEvent, iFolderId, bCheckKeyCode)
{
	console.log('Search folder: ' + iFolderId);

	if(!bCheckKeyCode || (oEvent.keyCode == 11) || (oEvent.keyCode == 13))
	{
		var sValue = jQuery('#filemanager-search').val();
		console.log('Searching for: ' + sValue);

		var sPostUrl = '" . ROOT_URL . "/filemanager/search.json';
		var oPostData = {};

		oPostData._form = 'filemanager-search';
		oPostData._id = 'filemanager-tiles';
		oPostData._language = '" . clsUser::getLanguage() . "';
		oPostData._method = 'post';
		oPostData._url = window.location.href;

		oPostData.search = sValue;
		oPostData.folder_id = iFolderId;

		oPostData.filemanager_element = '" . $sFilemanagerElement . "';
		oPostData.filemanager_type = '" . $sFilemanagerType . "';
		oPostData.filemanager_value = '" . $sFilemanagerValue . "';

		JS_WEBSITE.postData(sPostUrl, oPostData);
	}
}

function selectFile(oFile)
{
	console.log('selectFile()');
	console.log(oFile);

	if(window.opener)
	{
		console.log('" . $sFilemanagerElement . "');
		console.log(oFile.source);

		window.opener.jQuery('" . $sFilemanagerElement . "').val(oFile ? oFile.source : ''); // URL
		window.opener.jQuery('" . $sFilemanagerElement . "__0').val(oFile ? oFile.source : ''); // URL
		window.opener.jQuery('" . $sFilemanagerElement . "__1').val(oFile ? oFile.name : ''); // Name
		window.opener.jQuery('" . $sFilemanagerElement . "__2').val(oFile ? oFile.title : ''); // Title
		window.opener.jQuery('" . $sFilemanagerElement . "__3').val(oFile ? oFile.description : ''); // Alt
		window.close();
	}
	else
	{
		alert('Unknown window.opener!');
	}
}

function selectFolder(iFolderId)
{
	console.log('Set folder to: ' + iFolderId);
	document.location.href = '" . $sManagerUrl . "&filemanager[folder]=' + iFolderId;
}

function setInlinePopup(sTitle, sContent, bClose)
{
	var sHtml = '<div class=\"web-inlinepopup\"><div class=\"inlinepopup-content max-width-600\"><div class=\"inlinepopup-header\"><div class=\"inlinepopup-title\">' + sTitle + '</div>' + (bClose ? '<div class=\"inlinepopup-close\" onclick=\"javascript: jQuery(this).closest(\'.web-inlinepopup\').remove();\" title=\"" . h('Close') . "\"></div>' : '') + '</div><div class=\"inlinepopup-body\" style=\"padding: 10px;\">' + sContent + '</div></div>';
	jQuery('body').append(sHtml);
}

function setPreview(oFile)
{
	console.log('setPreview()');
	console.log(oFile);

	let sSelectElement = '" . $sFilemanagerElement . "';
	let sSelectType = '" . $sFilemanagerType . "';
	let sSelectHtml = '';

	if(sSelectElement)
	{
		let bSelectable = false;

		if(sSelectType && (sSelectType != 'file'))
		{
			if(oFile.type == sSelectType)
			{
				bSelectable = true;
			}
		}
		else
		{
			bSelectable = true;
		}

		if(bSelectable)
		{
			sSelectHtml = '<div class=\"icon\"" . fa('fa-file-import', 40) . " onclick=\"javascript: selectFile(' + JS_WEBSITE.escapeHtml(JSON.stringify(oFile)) + ');\" title=\"" . h('Select') . "\"></div>';
		}
	}

	var sHtml = '<form id=\"filemanager-preview\">';
	sHtml += '<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">';

	if(oFile.type == 'image')
	{
		sHtml += '<tr onclick=\"javascript: openFile(' + JS_WEBSITE.escapeHtml(JSON.stringify(oFile)) + ');\" title=\"" . h('View image', [], 'filemanager') . "\"><td align=\"left\" colspan=\"2\"><div class=\"image\"><div class=\"background-image background-image-contain ratio-4x3\" style=\"--background-image: url(\'' + oFile.source_url + '\')\"></div></div></td></tr>';

		if(oFile.extension == 'svg')
		{
			sHtml += '<tr><td align=\"center\" colspan=\"2\" height=\"30\" valign=\"middle\"><i>Scalable Image</i></td></tr>';
		}
		else
		{
			sHtml += '<tr><td align=\"center\" colspan=\"2\" height=\"30\" valign=\"middle\">' + oFile.width + ' x ' + oFile.height + '</td></tr>';
		}
	}
	else
	{
		sHtml += '<tr onclick=\"javascript: openFile(' + JS_WEBSITE.escapeHtml(JSON.stringify(oFile)) + ');\" title=\"" . h('Download file', [], 'filemanager') . "\"><td align=\"left\" colspan=\"2\"><div class=\"image ratio-4x3 extension-' + oFile.extension + '\"></div></td></tr>';
		sHtml += '<tr><td align=\"center\" colspan=\"2\" height=\"30\" valign=\"middle\">&nbsp;</td></tr>';
	}

	sHtml += '</table>';

	sHtml += '<table border=\"0\" bordercolor=\"#CCCCCC\" cellpadding=\"4\" cellspacing=\"0\" width=\"100%\"><tr><td align=\"left\" valign=\"top\">';
	sHtml += '<div style=\"margin-top: 0px;\"><b>" . h('Filename') . "</b><br>' + JS_WEBSITE.escapeHtml(oFile.title) + '</div>';
	sHtml += '<div style=\"margin-top: 12px;\"><b>" . h('Type') . "</b><br>' + JS_WEBSITE.escapeHtml(oFile.type) + ' <i>(.' + JS_WEBSITE.escapeHtml(oFile.extension) + ')</i></div>';
	sHtml += '<div style=\"margin-top: 12px;\"><b>" . h('Folder') . "</b><br>/ ' + JS_WEBSITE.escapeHtml(oFile.folder_path) + '</div>';
	sHtml += '<div style=\"margin-top: 12px;\"><b>" . h('Source') . "</b><br>' + JS_WEBSITE.escapeHtml(oFile.source) + '</div>';
	sHtml += '<div style=\"margin-top: 12px;\"><b>" . h('File size') . "</b><br>' + JS_WEBSITE.escapeHtml(oFile.size) + ' MB</div>';
	sHtml += '</td></tr></table>';


	sHtml += '<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">';
	sHtml += '<tr><td align=\"right\" colspan=\"2\" valign=\"top\">' + sSelectHtml + '<div class=\"icon\"" . fa('fa-cloud-download', 40) . " onclick=\"javascript: openFile(' + JS_WEBSITE.escapeHtml(JSON.stringify(oFile)) + ');\" title=\"" . h('Download') . "\"></div><div class=\"icon\"" . fa('fa-edit', 40) . " onclick=\"javascript: editFile(' + JS_WEBSITE.escapeHtml(JSON.stringify(oFile)) + ');\" title=\"" . h('Update') . "\"></div><div class=\"icon\"" . fa('fa-trash', 40) . " onclick=\"javascript: deleteFile(' + JS_WEBSITE.escapeHtml(JSON.stringify(oFile)) + ');\" title=\"" . h('Remove') . "\"></div></td></tr>';
	sHtml += '</table>';
	sHtml += '</form>';


	jQuery('.filemanager .media .preview').html(sHtml);
}

function uploadFiles(iFolderId)
{
	jQuery('#filemanager-upload').toggle();
}
";
	$oHtmlBuilder->addJsCode($sJavascript, 'BODY');


	$sJavascript = 'JS_FILEMANAGER_BULKUPLOADER.init();';
	$oHtmlBuilder->addJsCode($sJavascript, 'READY');



	$oHtmlBuilder->addBody($sHtml);

	echo $oHtmlBuilder->output();
	exit;
