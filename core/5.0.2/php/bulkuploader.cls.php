<?php

	class clsBulkuploader
	{
		public static function getHtml(string $sFieldName = 'bulkuploader')
		{
			// <form method="post" action="upload.php" enctype="multipart/form-data" novalidate="novalidate" class="bulkuploader-form" name="bulkuploader">
			$sFieldId = clsString::toSlug($sFieldName);

			$sHtml = '
		<div class="bulkuploader">
			<div class="bulkuploader-form">
				<label for="' . $sFieldId . '"><svg class="bulkuploader-form-icon" xmlns="http://www.w3.org/2000/svg" width="50" height="43" viewBox="0 0 50 43"><path d="M48.4 26.5c-.9 0-1.7.7-1.7 1.7v11.6h-43.3v-11.6c0-.9-.7-1.7-1.7-1.7s-1.7.7-1.7 1.7v13.2c0 .9.7 1.7 1.7 1.7h46.7c.9 0 1.7-.7 1.7-1.7v-13.2c0-1-.7-1.7-1.7-1.7zm-24.5 6.1c.3.3.8.5 1.2.5.4 0 .9-.2 1.2-.5l10-11.6c.7-.7.7-1.7 0-2.4s-1.7-.7-2.4 0l-7.1 8.3v-25.3c0-.9-.7-1.7-1.7-1.7s-1.7.7-1.7 1.7v25.3l-7.1-8.3c-.7-.7-1.7-.7-2.4 0s-.7 1.7 0 2.4l10 11.6z"></svg></label>
				<div class="bulkuploader-form-input">
					<input type="file" name="' . $sFieldName . '[]" id="' . $sFieldId . '" class="bulkuploader-form-file" data-multiple-caption="{count} ' . h('files selected', null, 'bulkuploader') . '" multiple="multiple">
					<label for="' . $sFieldId . '"><strong>' . h('Select a file', null, 'bulkuploader') . '</strong><br><span class="bulkuploader-form-dragndrop"> ' . h('or drag a file into this area', null, 'bulkuploader') . '</span>.</label>
					<button type="submit" class="bulkuploader-form-button">' . h('Upload', null, 'bulkuploader') . '</button>
				</div>
				<div class="bulkuploader-form-messages"></div>
			</div>
		</div>';

/*
				<div class="bulkuploader-form-uploading">' . h('Files are uploading', null, 'bulkuploader') . '&hellip;</div>
				<div class="bulkuploader-form-success">' . h('Files are uploaded', null, 'bulkuploader') . '. <br><a href="' . clsString::escapeHtml(SELF_URL) . '" class="bulkuploader-form-restart" role="button">' . h('Upload more files?', null, 'bulkuploader') . '</a></div>
				<div class="bulkuploader-form-error">' . h('Error while uploading', null, 'bulkuploader') . '<br><span></span>. <br><a href="' . clsString::escapeHtml(SELF_URL) . '" class="bulkuploader-form-restart" role="button">' . h('Please try again!', null, 'bulkuploader') . '</a></div>

*/

			return $sHtml;
		}

		public static function getForm(string $sFieldName = 'bulkuploader', string $sFormName = 'bulkuploader', string $sFormUrl = '', array $aParams = [])
		{
			$sFieldId = clsString::toSlug($sFieldName);

			$sHtml = '
		<div class="bulkuploader">
			<form method="post" action="' . clsString::escapeHtml($sFormUrl) . '" enctype="multipart/form-data" novalidate="novalidate" class="bulkuploader-form" name="' . $sFormName. '">
				<input type="hidden" name="_form" value="' . $sFormName. '">';

			foreach($aParams as $k => $v)
			{
				$sHtml .= '
				<input type="hidden" name="' . clsString::escapeHtml($k) . '" value="' . clsString::escapeHtml($v) . '">';
			}

			$sHtml .= '
				<label for="' . $sFieldId . '"><svg class="bulkuploader-form-icon" xmlns="http://www.w3.org/2000/svg" width="50" height="43" viewBox="0 0 50 43"><path d="M48.4 26.5c-.9 0-1.7.7-1.7 1.7v11.6h-43.3v-11.6c0-.9-.7-1.7-1.7-1.7s-1.7.7-1.7 1.7v13.2c0 .9.7 1.7 1.7 1.7h46.7c.9 0 1.7-.7 1.7-1.7v-13.2c0-1-.7-1.7-1.7-1.7zm-24.5 6.1c.3.3.8.5 1.2.5.4 0 .9-.2 1.2-.5l10-11.6c.7-.7.7-1.7 0-2.4s-1.7-.7-2.4 0l-7.1 8.3v-25.3c0-.9-.7-1.7-1.7-1.7s-1.7.7-1.7 1.7v25.3l-7.1-8.3c-.7-.7-1.7-.7-2.4 0s-.7 1.7 0 2.4l10 11.6z"></svg></label>
				<div class="bulkuploader-form-input">
					<input type="file" name="' . $sFieldName . '[]" id="' . $sFieldId . '" class="bulkuploader-form-file" data-multiple-caption="{count} bestanden geselecteerd" multiple="multiple">
					<label for="' . $sFieldId . '"><strong>Kies een bestand</strong><br><span class="bulkuploader-form-dragndrop"> of sleep bestanden in dit vak</span>.</label>
					<button type="submit" class="bulkuploader-form-button">Uploaden</button>
				</div>
				<div class="bulkuploader-form-uploading">' . h('Files are uploading', null, 'bulkuploader') . '&hellip;</div>
				<div class="bulkuploader-form-error">' . h('Error while uploading', null, 'bulkuploader') . '<br><span></span>. <br><a href="' . clsString::escapeHtml(SELF_URL) . '" class="bulkuploader-form-restart" role="button">' . h('Please try again!', null, 'bulkuploader') . '</a></div>
				<div class="bulkuploader-form-messages"></div>
			</form>
		</div>';



			return $sHtml;
		}
	}
