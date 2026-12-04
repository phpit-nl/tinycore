<?php

	$sData = clsGet::getText('data');
	clsImage::doQrcode($sData, false, 'H');
