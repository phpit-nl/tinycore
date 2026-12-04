<?php

	if(DEBUG_MODE)
	{
		http_response_code(500);
		echo '<h1>Internal Server Error</h1>';
		echo '<p>The server cannot process your request.</p>';

		if(clsUser::getId())
		{
			echo '<p><i>U bent ingelogd als ' . clsString::escapeHtml(clsUser::getName()) . ' (' . clsString::escapeHtml(clsUser::getEmail()) . ').</i></p>';
		}
		else
		{
			echo '<p><i>U bent niet ingelogd.</i></p>';
		}

		echo '<p><i>Uw IP: ' . $_SERVER['REMOTE_ADDR'] . '</i></p>';
		echo '<p><a href="' . clsString::escapeHtml(ROOT_URL . '?login[redirect]=' . clsString::escapeUrl(SELF_URL)) . '">Please continue &raquo;</a>.</p>';
		exit;
	}
	else
	{
		clsUrl::redirect(ROOT_URL . '?login[redirect]=' . clsString::escapeUrl(SELF_URL));
	}
