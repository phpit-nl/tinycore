<?php

	class clsOptions
	{
        protected static $aCities = [
            ['name' => '\'s-Graveland', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.244167', 'longitude' => '5.121111'],
            ['name' => '\'s-Gravendeel', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7792843', 'longitude' => '4.6180902'],
            ['name' => '\'s-Gravenmoer', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6588074', 'longitude' => '4.942094'],
            ['name' => '\'s-Gravenpolder', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4601331', 'longitude' => '3.90371'],
            ['name' => '\'s-Gravenzande', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0070288', 'longitude' => '4.1643986'],
            ['name' => '\'s-Heer-Abtskerke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.470885', 'longitude' => '3.8817753'],
            ['name' => '\'s-Heer-Arendskerke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4916391', 'longitude' => '3.8231764'],
            ['name' => '\'s-Heer-Hendrikskinderen', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5023009', 'longitude' => '3.8613904'],
            ['name' => '\'s-Heerenberg', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8765436', 'longitude' => '6.2586522'],
            ['name' => '\'s-Heerenbroek', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5384188', 'longitude' => '6.0121874'],
            ['name' => '\'s-Heerenhoek', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4530498', 'longitude' => '3.7697674'],
            ['name' => '\'s-Hertogenbosch', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7308226', 'longitude' => '5.2888925'],
            ['name' => '\'t Goy', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0016048', 'longitude' => '5.2219072'],
            ['name' => '\'t Haantje', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8143455', 'longitude' => '6.8220143'],
            ['name' => '\'t Harde', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.4154103', 'longitude' => '5.8839833'],
            ['name' => '\'t Loo Oldebroek', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.4458724', 'longitude' => '5.9535445'],
            ['name' => '\'t Veld', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7398968', 'longitude' => '4.8548368'],
            ['name' => '\'t Waar', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2238038', 'longitude' => '6.9411429'],
            ['name' => '\'t Zand', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.8366902', 'longitude' => '4.7563978'],
            ['name' => '\'t Zandt', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3661197', 'longitude' => '6.7744058'],
            ['name' => 'Aadorp', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.37416', 'longitude' => '6.6289088'],
            ['name' => 'Aagtekerke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5466135', 'longitude' => '3.511869'],
            ['name' => 'Aalden', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7918073', 'longitude' => '6.7175711'],
            ['name' => 'Aalsmeer', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2802074', 'longitude' => '4.7932523'],
            ['name' => 'Aalsmeerderbrug', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2738103', 'longitude' => '4.7497732'],
            ['name' => 'Aalst', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7822878', 'longitude' => '5.1260223'],
            ['name' => 'Aalsum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3378209', 'longitude' => '6.0033683'],
            ['name' => 'Aalten', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9178718', 'longitude' => '6.594148'],
            ['name' => 'Aardenburg', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2742727', 'longitude' => '3.4453328'],
            ['name' => 'Aarlanderveen', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1409426', 'longitude' => '4.728984'],
            ['name' => 'Aarle-Rixtel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5096192', 'longitude' => '5.6364183'],
            ['name' => 'Aartswoud', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7427274', 'longitude' => '4.9496928'],
            ['name' => 'Abbega', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0192891', 'longitude' => '5.5716955'],
            ['name' => 'Abbekerk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7316774', 'longitude' => '5.0170886'],
            ['name' => 'Abbenbroek', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.84872', 'longitude' => '4.2428247'],
            ['name' => 'Abbenes', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2328358', 'longitude' => '4.5915174'],
            ['name' => 'Abcoude', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.272071', 'longitude' => '4.9704743'],
            ['name' => 'Achlum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1480338', 'longitude' => '5.4847188'],
            ['name' => 'Achterveld', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1366519', 'longitude' => '5.4965062'],
            ['name' => 'Achterveld', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.137778', 'longitude' => '5.521111'],
            ['name' => 'Achthuizen', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.6874623', 'longitude' => '4.280891'],
            ['name' => 'Achtmaal', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4541025', 'longitude' => '4.5832867'],
            ['name' => 'Acquoy', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8794348', 'longitude' => '5.1346229'],
            ['name' => 'Adorp', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2746405', 'longitude' => '6.5339811'],
            ['name' => 'Aduard', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2567715', 'longitude' => '6.4596001'],
            ['name' => 'Aerdenhout', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3645889', 'longitude' => '4.5965109'],
            ['name' => 'Aerdt', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8939934', 'longitude' => '6.083127'],
            ['name' => 'Afferden', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8793927', 'longitude' => '5.6338617'],
            ['name' => 'Afferden', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.5279781', 'longitude' => '5.5953508'],
            ['name' => 'Agelo', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3925', 'longitude' => '6.886111'],
            ['name' => 'Akersloot', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5609159', 'longitude' => '4.7338008'],
            ['name' => 'Akkrum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0493736', 'longitude' => '5.8341466'],
            ['name' => 'Akmarijp', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0056557', 'longitude' => '5.7886028'],
            ['name' => 'Albergen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3732628', 'longitude' => '6.7636425'],
            ['name' => 'Alblasserdam', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8727595', 'longitude' => '4.6874869'],
            ['name' => 'Alde Leie', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2927064', 'longitude' => '5.7677418'],
            ['name' => 'Aldeboarn', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0481093', 'longitude' => '5.8924892'],
            ['name' => 'Aldtsjerk', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2643034', 'longitude' => '5.8891236'],
            ['name' => 'Alem', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7875937', 'longitude' => '5.3408986'],
            ['name' => 'Alkmaar', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6687557', 'longitude' => '4.7640492'],
            ['name' => 'Allingawier', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0476961', 'longitude' => '5.4459764'],
            ['name' => 'Almelo', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3854309', 'longitude' => '6.6431854'],
            ['name' => 'Almen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1579224', 'longitude' => '6.3023448'],
            ['name' => 'Almere', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.3532452', 'longitude' => '5.1483313'],
            ['name' => 'Almkerk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7719653', 'longitude' => '4.9609986'],
            ['name' => 'Alphen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8228055', 'longitude' => '5.4731012'],
            ['name' => 'Alphen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4823836', 'longitude' => '4.9533065'],
            ['name' => 'Alphen aan den Rijn', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1024489', 'longitude' => '4.6477615'],
            ['name' => 'Alteveer', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.0523346', 'longitude' => '6.9840931'],
            ['name' => 'Alteveer', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1111584', 'longitude' => '6.4330578'],
            ['name' => 'Altforst', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8492801', 'longitude' => '5.565354'],
            ['name' => 'Ambt Delden', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.2707575', 'longitude' => '6.6395438'],
            ['name' => 'Ameide', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9543595', 'longitude' => '4.9624281'],
            ['name' => 'Amen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.942347', 'longitude' => '6.6122589'],
            ['name' => 'America', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4362036', 'longitude' => '5.9792472'],
            ['name' => 'Amerongen', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0025516', 'longitude' => '5.4604852'],
            ['name' => 'Amersfoort', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.2037461', 'longitude' => '5.4215561'],
            ['name' => 'Ammerstol', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9273544', 'longitude' => '4.8077745'],
            ['name' => 'Ammerzoden', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7481635', 'longitude' => '5.2227623'],
            ['name' => 'Amstelhoek', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.2317442', 'longitude' => '4.8349976'],
            ['name' => 'Amstelveen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2603518', 'longitude' => '4.8716177'],
            ['name' => 'Amstenrade', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9394805', 'longitude' => '5.9247853'],
            ['name' => 'Amsterdam', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3295182', 'longitude' => '4.9227935'],
            ['name' => 'Amsterdam-Zuidoost', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3110148', 'longitude' => '5.0140928'],
            ['name' => 'Andel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7851101', 'longitude' => '5.0548909'],
            ['name' => 'Andelst', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9074859', 'longitude' => '5.7288373'],
            ['name' => 'Anderen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.001206', 'longitude' => '6.6852742'],
            ['name' => 'Andijk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7454906', 'longitude' => '5.2208756'],
            ['name' => 'Ane', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.613657', 'longitude' => '6.6530537'],
            ['name' => 'Anerveen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6314083', 'longitude' => '6.6572574'],
            ['name' => 'Anevelde', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5975062', 'longitude' => '6.6496078'],
            ['name' => 'Angeren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9163268', 'longitude' => '5.9568715'],
            ['name' => 'Angerlo', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9956681', 'longitude' => '6.1334407'],
            ['name' => 'Anjum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3743702', 'longitude' => '6.1266778'],
            ['name' => 'Ankeveen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2642195', 'longitude' => '5.098253'],
            ['name' => 'Anloo', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0430181', 'longitude' => '6.6980796'],
            ['name' => 'Anna Paulowna', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.8616158', 'longitude' => '4.8238091'],
            ['name' => 'Annen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0589104', 'longitude' => '6.7213678'],
            ['name' => 'Annerveenschekanaal', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0773086', 'longitude' => '6.8025962'],
            ['name' => 'Ansen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7824535', 'longitude' => '6.3341311'],
            ['name' => 'Apeldoorn', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1934001', 'longitude' => '5.9403733'],
            ['name' => 'Appelscha', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9523997', 'longitude' => '6.3563031'],
            ['name' => 'Appeltern', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8321175', 'longitude' => '5.5846537'],
            ['name' => 'Appingedam', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3086782', 'longitude' => '6.8314034'],
            ['name' => 'Arcen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4763636', 'longitude' => '6.1809478'],
            ['name' => 'Arkel', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8657393', 'longitude' => '4.9974993'],
            ['name' => 'Arnemuiden', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5011231', 'longitude' => '3.6759015'],
            ['name' => 'Arnhem', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.958901', 'longitude' => '5.8435647'],
            ['name' => 'Arriën', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5333333', 'longitude' => '6.45'],
            ['name' => 'Arum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.12943', 'longitude' => '5.4774311'],
            ['name' => 'Asch', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9304493', 'longitude' => '5.310839'],
            ['name' => 'Asperen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8812375', 'longitude' => '5.1127984'],
            ['name' => 'Assen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9998813', 'longitude' => '6.5064207'],
            ['name' => 'Assendelft', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4888077', 'longitude' => '4.7480377'],
            ['name' => 'Asten', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4029943', 'longitude' => '5.7440776'],
            ['name' => 'Augsbuurt', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.266667', 'longitude' => '6.163889'],
            ['name' => 'Augustinusga', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2182273', 'longitude' => '6.1608938'],
            ['name' => 'Austerlitz', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0787082', 'longitude' => '5.3148079'],
            ['name' => 'Avenhorn', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6194727', 'longitude' => '4.9527342'],
            ['name' => 'Axel', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2668789', 'longitude' => '3.9094234'],
            ['name' => 'Azewijn', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8869632', 'longitude' => '6.3056136'],
            ['name' => 'Baaiduinen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3773557', 'longitude' => '5.2868677'],
            ['name' => 'Baaium', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1648887', 'longitude' => '5.6222558'],
            ['name' => 'Baak', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0762516', 'longitude' => '6.2252849'],
            ['name' => 'Baambrugge', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.2462306', 'longitude' => '4.9886094'],
            ['name' => 'Baard', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1422439', 'longitude' => '5.66849'],
            ['name' => 'Baarland', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4083744', 'longitude' => '3.8829049'],
            ['name' => 'Baarle-Nassau', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.427796', 'longitude' => '4.9182291'],
            ['name' => 'Baarlo', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.7374104', 'longitude' => '5.9498583'],
            ['name' => 'Baarlo', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.3301266', 'longitude' => '6.0950702'],
            ['name' => 'Baarn', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1972093', 'longitude' => '5.242189'],
            ['name' => 'Baars', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.8133461', 'longitude' => '6.0909096'],
            ['name' => 'Babberich', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9067702', 'longitude' => '6.1121712'],
            ['name' => 'Babyloniënbroek', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.75', 'longitude' => '5.05'],
            ['name' => 'Bad Nieuweschans', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.183333', 'longitude' => '7.2'],
            ['name' => 'Badhoevedorp', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.333333', 'longitude' => '4.783333'],
            ['name' => 'Baexem', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2246814', 'longitude' => '5.8800423'],
            ['name' => 'Baflo', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3626014', 'longitude' => '6.514347'],
            ['name' => 'Bakel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5045426', 'longitude' => '5.7401648'],
            ['name' => 'Bakhuizen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8686496', 'longitude' => '5.45515'],
            ['name' => 'Bakkeveen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.079226', 'longitude' => '6.2583855'],
            ['name' => 'Balgoij', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.780278', 'longitude' => '5.713889'],
            ['name' => 'Balinge', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8110432', 'longitude' => '6.6294951'],
            ['name' => 'Balk', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8972249', 'longitude' => '5.5798871'],
            ['name' => 'Balkbrug', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6005467', 'longitude' => '6.391224'],
            ['name' => 'Balloërveld', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.02385', 'longitude' => '6.63893'],
            ['name' => 'Balloo', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9960925', 'longitude' => '6.6311548'],
            ['name' => 'Ballum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.4440723', 'longitude' => '5.6860721'],
            ['name' => 'Baneheide', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8183424', 'longitude' => '5.9753571'],
            ['name' => 'Banholt', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.7923877', 'longitude' => '5.8073292'],
            ['name' => 'Bant', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.7668017', 'longitude' => '5.7499054'],
            ['name' => 'Bantega', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8416244', 'longitude' => '5.7972027'],
            ['name' => 'Barchem', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1242208', 'longitude' => '6.4486221'],
            ['name' => 'Barendrecht', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8601475', 'longitude' => '4.5018768'],
            ['name' => 'Barger-Compascuum', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7548724', 'longitude' => '7.0416603'],
            ['name' => 'Barneveld', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1392406', 'longitude' => '5.6055848'],
            ['name' => 'Barsingerhorn', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7852727', 'longitude' => '4.8451104'],
            ['name' => 'Basse', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.8046033', 'longitude' => '6.031882'],
            ['name' => 'Batenburg', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8224967', 'longitude' => '5.6295322'],
            ['name' => 'Bathmen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.2503032', 'longitude' => '6.2860997'],
            ['name' => 'Bavel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5493034', 'longitude' => '4.8459967'],
            ['name' => 'Bears', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1560181', 'longitude' => '5.7339966'],
            ['name' => 'Bedum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3016754', 'longitude' => '6.5998288'],
            ['name' => 'Beegden', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1896078', 'longitude' => '5.9178131'],
            ['name' => 'Beek', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9394539', 'longitude' => '5.7937326'],
            ['name' => 'Beek', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9075508', 'longitude' => '6.189802'],
            ['name' => 'Beek en Donk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5394924', 'longitude' => '5.6302688'],
            ['name' => 'Beek-Ubbergen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8325697', 'longitude' => '5.9299505'],
            ['name' => 'Beekbergen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1596662', 'longitude' => '5.9641562'],
            ['name' => 'Beemte Broekland', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.255833', 'longitude' => '5.99'],
            ['name' => 'Beers', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7262186', 'longitude' => '5.8254961'],
            ['name' => 'Beerta', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1744661', 'longitude' => '7.0971058'],
            ['name' => 'Beerze', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5136479', 'longitude' => '6.5279649'],
            ['name' => 'Beerzerveld', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4931864', 'longitude' => '6.5751177'],
            ['name' => 'Beesd', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8874751', 'longitude' => '5.1940016'],
            ['name' => 'Beesel', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2696984', 'longitude' => '6.0468338'],
            ['name' => 'Beets', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5887299', 'longitude' => '4.978728'],
            ['name' => 'Beetsterzwaag', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0594184', 'longitude' => '6.0782764'],
            ['name' => 'Beilen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8476653', 'longitude' => '6.5068817'],
            ['name' => 'Beinsdorp', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2860513', 'longitude' => '4.5950793'],
            ['name' => 'Belfeld', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.3136515', 'longitude' => '6.1209199'],
            ['name' => 'Bellingwolde', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.110946', 'longitude' => '7.1786335'],
            ['name' => 'Belt-Schutsloot', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6710661', 'longitude' => '6.0640437'],
            ['name' => 'Beltrum', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0680567', 'longitude' => '6.5634316'],
            ['name' => 'Bemelen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.846974', 'longitude' => '5.7638236'],
            ['name' => 'Bemmel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.889401', 'longitude' => '5.8953743'],
            ['name' => 'Beneden-Leeuwen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8823027', 'longitude' => '5.5178903'],
            ['name' => 'Bennebroek', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3210009', 'longitude' => '4.5997365'],
            ['name' => 'Bennekom', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9991039', 'longitude' => '5.6747544'],
            ['name' => 'Benneveld', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.776578', 'longitude' => '6.7461816'],
            ['name' => 'Benningbroek', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7042382', 'longitude' => '5.0135027'],
            ['name' => 'Benschop', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0073727', 'longitude' => '4.9803792'],
            ['name' => 'Bentelo', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.2253675', 'longitude' => '6.6836861'],
            ['name' => 'Benthuizen', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0766777', 'longitude' => '4.5430066'],
            ['name' => 'Bentveld', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3658414', 'longitude' => '4.5753075'],
            ['name' => 'Berg en Dal', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8203581', 'longitude' => '5.9356513'],
            ['name' => 'Berg en Terblijt', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.86112', 'longitude' => '5.78447'],
            ['name' => 'Bergambacht', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9343982', 'longitude' => '4.7856832'],
            ['name' => 'Bergeijk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3197162', 'longitude' => '5.3574995'],
            ['name' => 'Bergen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.5998657', 'longitude' => '6.0329977'],
            ['name' => 'Bergen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6782009', 'longitude' => '4.7288726'],
            ['name' => 'Bergen aan Zee', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6610417', 'longitude' => '4.6318186'],
            ['name' => 'Bergen op Zoom', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4700261', 'longitude' => '4.3130711'],
            ['name' => 'Bergentheim', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5267308', 'longitude' => '6.6147783'],
            ['name' => 'Bergharen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8504049', 'longitude' => '5.6661841'],
            ['name' => 'Berghem', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7709329', 'longitude' => '5.5684345'],
            ['name' => 'Bergschenhoek', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9850209', 'longitude' => '4.4928735'],
            ['name' => 'Beringe', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.3368412', 'longitude' => '5.9482681'],
            ['name' => 'Berkel en Rodenrijs', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9979283', 'longitude' => '4.4672927'],
            ['name' => 'Berkel-Enschot', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5878583', 'longitude' => '5.1465219'],
            ['name' => 'Berkenwoude', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.945159', 'longitude' => '4.7068241'],
            ['name' => 'Berkhout', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6404363', 'longitude' => '4.9985175'],
            ['name' => 'Berlicum', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6788511', 'longitude' => '5.4012001'],
            ['name' => 'Berltsum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2445169', 'longitude' => '5.6533376'],
            ['name' => 'Bern', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7483122', 'longitude' => '5.1656063'],
            ['name' => 'Best', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4998935', 'longitude' => '5.3752502'],
            ['name' => 'Beugen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6729024', 'longitude' => '5.9373811'],
            ['name' => 'Beuningen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8515613', 'longitude' => '5.7612389'],
            ['name' => 'Beuningen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3588012', 'longitude' => '6.9978225'],
            ['name' => 'Beusichem', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9476422', 'longitude' => '5.2879361'],
            ['name' => 'Beutenaken', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.7814337', 'longitude' => '5.8555215'],
            ['name' => 'Beverwijk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4767764', 'longitude' => '4.6811921'],
            ['name' => 'Biddinghuizen', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.4552356', 'longitude' => '5.692693'],
            ['name' => 'Bierum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3812415', 'longitude' => '6.8600041'],
            ['name' => 'Biervliet', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3271496', 'longitude' => '3.6446496'],
            ['name' => 'Biest-Houtakker', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5081801', 'longitude' => '5.1591711'],
            ['name' => 'Biezenmortel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6243382', 'longitude' => '5.1777074'],
            ['name' => 'Biggekerke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4997479', 'longitude' => '3.5243893'],
            ['name' => 'Bilthoven', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1455949', 'longitude' => '5.2058921'],
            ['name' => 'Bingelrade', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9762479', 'longitude' => '5.9261389'],
            ['name' => 'Bitgum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2370427', 'longitude' => '5.6884188'],
            ['name' => 'Bitgummole', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2351562', 'longitude' => '5.7075843'],
            ['name' => 'Bladel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.362963', 'longitude' => '5.2136395'],
            ['name' => 'Blankenham', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.7653927', 'longitude' => '5.8987326'],
            ['name' => 'Blaricum', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2726695', 'longitude' => '5.2480795'],
            ['name' => 'Blauwestad', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.166944', 'longitude' => '7.035556'],
            ['name' => 'Blauwhuis', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0225', 'longitude' => '5.532222'],
            ['name' => 'Bleiswijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0094799', 'longitude' => '4.5384196'],
            ['name' => 'Blesdijke', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8296248', 'longitude' => '6.0146236'],
            ['name' => 'Bleskensgraaf', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8724414', 'longitude' => '4.7842567'],
            ['name' => 'Blessum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.180992', 'longitude' => '5.7105786'],
            ['name' => 'Blije', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3523013', 'longitude' => '5.8615714'],
            ['name' => 'Blijham', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1069246', 'longitude' => '7.0749521'],
            ['name' => 'Blitterswijck', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.5317535', 'longitude' => '6.1089177'],
            ['name' => 'Bloemendaal', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4049474', 'longitude' => '4.6201852'],
            ['name' => 'Blokker', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6607893', 'longitude' => '5.0847617'],
            ['name' => 'Blokzijl', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.7260165', 'longitude' => '5.9621294'],
            ['name' => 'Boazum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0884393', 'longitude' => '5.6965448'],
            ['name' => 'Bocholtz', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8180412', 'longitude' => '6.0088551'],
            ['name' => 'Bodegraven', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0823259', 'longitude' => '4.7460844'],
            ['name' => 'Boekel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6028789', 'longitude' => '5.6743158'],
            ['name' => 'Boelenslaan', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1615492', 'longitude' => '6.1460059'],
            ['name' => 'Boer', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2154852', 'longitude' => '5.5658264'],
            ['name' => 'Boerakker', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1827877', 'longitude' => '6.3185826'],
            ['name' => 'Boesingheliede', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3610933', 'longitude' => '4.7255443'],
            ['name' => 'Boijl', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9101278', 'longitude' => '6.2007187'],
            ['name' => 'Boksum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.176945', 'longitude' => '5.7280173'],
            ['name' => 'Bolsward', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0689611', 'longitude' => '5.5429188'],
            ['name' => 'Bontebok', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9632199', 'longitude' => '6.0281857'],
            ['name' => 'Boornbergum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0824994', 'longitude' => '6.0439752'],
            ['name' => 'Boornzwaag', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.958372', 'longitude' => '5.7456541'],
            ['name' => 'Borculo', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1135036', 'longitude' => '6.5203603'],
            ['name' => 'Borger', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9296213', 'longitude' => '6.7925791'],
            ['name' => 'Borgercompagnie', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1342843', 'longitude' => '6.8055932'],
            ['name' => 'Borgsweer', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.297626', 'longitude' => '7.0137074'],
            ['name' => 'Born', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0340446', 'longitude' => '5.810984'],
            ['name' => 'Borne', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3031574', 'longitude' => '6.7740461'],
            ['name' => 'Bornerbroek', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3085181', 'longitude' => '6.655053'],
            ['name' => 'Bornwird', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3340004', 'longitude' => '5.9544077'],
            ['name' => 'Borssele', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4256645', 'longitude' => '3.7336697'],
            ['name' => 'Bosch en Duin', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1230239', 'longitude' => '5.2421204'],
            ['name' => 'Boschoord', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.883333', 'longitude' => '6.216667'],
            ['name' => 'Boskoop', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0742845', 'longitude' => '4.6584762'],
            ['name' => 'Bosschenhoofd', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5608187', 'longitude' => '4.5423737'],
            ['name' => 'Botlek', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8749478', 'longitude' => '4.282547'],
            ['name' => 'Bourtange', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.0066519', 'longitude' => '7.1922626'],
            ['name' => 'Boven-Leeuwen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.885586', 'longitude' => '5.551554'],
            ['name' => 'Bovenkarspel', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6984453', 'longitude' => '5.2496041'],
            ['name' => 'Bovensmilde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9778674', 'longitude' => '6.4783777'],
            ['name' => 'Boxmeer', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6452689', 'longitude' => '5.9566657'],
            ['name' => 'Boxtel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5963601', 'longitude' => '5.341663'],
            ['name' => 'Braamt', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9226581', 'longitude' => '6.2643586'],
            ['name' => 'Brakel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8186409', 'longitude' => '5.0934983'],
            ['name' => 'Brandwijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8895768', 'longitude' => '4.813418'],
            ['name' => 'Brantgum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3521088', 'longitude' => '5.9301891'],
            ['name' => 'Breda', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5837112', 'longitude' => '4.7131286'],
            ['name' => 'Bredevoort', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9421422', 'longitude' => '6.6184985'],
            ['name' => 'Breedenbroek', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8757895', 'longitude' => '6.4692446'],
            ['name' => 'Breezand', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.8884709', 'longitude' => '4.8058095'],
            ['name' => 'Breezanddijk', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.02', 'longitude' => '5.206944'],
            ['name' => 'Breskens', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3945258', 'longitude' => '3.5558783'],
            ['name' => 'Breugel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5184209', 'longitude' => '5.5117846'],
            ['name' => 'Breukelen', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1710222', 'longitude' => '5.001329'],
            ['name' => 'Breukeleveen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.1758164', 'longitude' => '5.0706833'],
            ['name' => 'Brielle', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8980941', 'longitude' => '4.1537319'],
            ['name' => 'Briltil', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.242432', 'longitude' => '6.3885837'],
            ['name' => 'Britsum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2531453', 'longitude' => '5.7855529'],
            ['name' => 'Britswert', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1122141', 'longitude' => '5.6756875'],
            ['name' => 'Broek', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.983056', 'longitude' => '5.777222'],
            ['name' => 'Broek in Waterland', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4357808', 'longitude' => '4.9913157'],
            ['name' => 'Broek op Langedijk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6775172', 'longitude' => '4.8124467'],
            ['name' => 'Broekhuizen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4861249', 'longitude' => '6.1636824'],
            ['name' => 'Broekhuizen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.694214', 'longitude' => '6.2664905'],
            ['name' => 'Broekhuizenvorst', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4950867', 'longitude' => '6.1569232'],
            ['name' => 'Broekland', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.361667', 'longitude' => '6.2'],
            ['name' => 'Broeksterwâld', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.266667', 'longitude' => '6'],
            ['name' => 'Bronkhorst', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0757855', 'longitude' => '6.1809748'],
            ['name' => 'Bronneger', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9470825', 'longitude' => '6.8161901'],
            ['name' => 'Bronnegerveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9547586', 'longitude' => '6.8392262'],
            ['name' => 'Brouwershaven', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.7253972', 'longitude' => '3.9121993'],
            ['name' => 'Bruchem', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7867535', 'longitude' => '5.2383323'],
            ['name' => 'Brucht', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5517272', 'longitude' => '6.6095023'],
            ['name' => 'Bruchterveld', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5300436', 'longitude' => '6.6628427'],
            ['name' => 'Bruinehaar', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4700667', 'longitude' => '6.7053984'],
            ['name' => 'Bruinisse', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.6629014', 'longitude' => '4.094781'],
            ['name' => 'Brummen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0901666', 'longitude' => '6.1580145'],
            ['name' => 'Brunssum', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9370429', 'longitude' => '5.9422325'],
            ['name' => 'Bruntinge', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8173201', 'longitude' => '6.5825587'],
            ['name' => 'Buchten', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0404326', 'longitude' => '5.8104448'],
            ['name' => 'Budel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.2741027', 'longitude' => '5.5763506'],
            ['name' => 'Budel-Dorplein', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.2363484', 'longitude' => '5.5880076'],
            ['name' => 'Budel-Schoot', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.250289', 'longitude' => '5.5666271'],
            ['name' => 'Buggenum', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2323713', 'longitude' => '5.981036'],
            ['name' => 'Buinen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9318136', 'longitude' => '6.8355674'],
            ['name' => 'Buinerveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9348639', 'longitude' => '6.8804671'],
            ['name' => 'Buitenkaag', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2208157', 'longitude' => '4.5596967'],
            ['name' => 'Buitenpost', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2524947', 'longitude' => '6.1503754'],
            ['name' => 'Bunde', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8949717', 'longitude' => '5.7330167'],
            ['name' => 'Bunne', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1177942', 'longitude' => '6.5337887'],
            ['name' => 'Bunnik', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0665285', 'longitude' => '5.2007761'],
            ['name' => 'Bunschoten-Spakenburg', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.25', 'longitude' => '5.366667'],
            ['name' => 'Burdaard', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2913473', 'longitude' => '5.8887818'],
            ['name' => 'Buren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9103889', 'longitude' => '5.3340584'],
            ['name' => 'Buren', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.4474957', 'longitude' => '5.7998015'],
            ['name' => 'Burgerbrug', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7479569', 'longitude' => '4.7032325'],
            ['name' => 'Burgerveen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2404576', 'longitude' => '4.6805452'],
            ['name' => 'Burgh-Haamstede', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.695833', 'longitude' => '3.743333'],
            ['name' => 'Burgum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1936901', 'longitude' => '5.9913642'],
            ['name' => 'Burgwerd', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.086119', 'longitude' => '5.5458909'],
            ['name' => 'Burum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2733128', 'longitude' => '6.2299369'],
            ['name' => 'Bussum', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2624625', 'longitude' => '5.1513993'],
            ['name' => 'Buurmalsen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8927468', 'longitude' => '5.2935555'],
            ['name' => 'Cadier en Keer', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8283686', 'longitude' => '5.7661277'],
            ['name' => 'Cadzand', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3692317', 'longitude' => '3.4077694'],
            ['name' => 'Callantsoog', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.835097', 'longitude' => '4.6943765'],
            ['name' => 'Capelle aan den IJssel', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9154297', 'longitude' => '4.5449679'],
            ['name' => 'Castelré', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4333333', 'longitude' => '4.7833333'],
            ['name' => 'Castenray', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4891704', 'longitude' => '6.0358747'],
            ['name' => 'Casteren', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3964385', 'longitude' => '5.2383109'],
            ['name' => 'Castricum', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5410135', 'longitude' => '4.6787877'],
            ['name' => 'Chaam', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5046124', 'longitude' => '4.8633335'],
            ['name' => 'Clinge', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2693961', 'longitude' => '4.0888417'],
            ['name' => 'Coevorden', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6551202', 'longitude' => '6.7535997'],
            ['name' => 'Colijnsplaat', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5993241', 'longitude' => '3.8500147'],
            ['name' => 'Collendoorn', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5942909', 'longitude' => '6.5958059'],
            ['name' => 'Colmschate', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.248611', 'longitude' => '6.218333'],
            ['name' => 'Cornwerd', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0832949', 'longitude' => '5.3907465'],
            ['name' => 'Cothen', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '51.9981708', 'longitude' => '5.3080065'],
            ['name' => 'Creil', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.7632436', 'longitude' => '5.6585421'],
            ['name' => 'Cromvoirt', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6612638', 'longitude' => '5.2298416'],
            ['name' => 'Cruquius', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3360142', 'longitude' => '4.6347871'],
            ['name' => 'Cuijk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7408809', 'longitude' => '5.8573828'],
            ['name' => 'Culemborg', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.934285', 'longitude' => '5.1795081'],
            ['name' => 'Daarle', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4351093', 'longitude' => '6.536381'],
            ['name' => 'Daarlerveen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4427788', 'longitude' => '6.5770881'],
            ['name' => 'Dalem', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8264014', 'longitude' => '5.0070217'],
            ['name' => 'Dalen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6994032', 'longitude' => '6.7567822'],
            ['name' => 'Dalerpeel', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6795361', 'longitude' => '6.6596398'],
            ['name' => 'Dalerveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6950496', 'longitude' => '6.8099187'],
            ['name' => 'Dalfsen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.52525', 'longitude' => '6.2888083'],
            ['name' => 'Dalmsholte', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4775637', 'longitude' => '6.3602991'],
            ['name' => 'Damwâld', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.283333', 'longitude' => '6'],
            ['name' => 'Darp', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7748364', 'longitude' => '6.2036734'],
            ['name' => 'De Bilt', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1033971', 'longitude' => '5.1979647'],
            ['name' => 'De Blesse', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8428329', 'longitude' => '6.041826'],
            ['name' => 'De Bult', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.814115', 'longitude' => '6.1242803'],
            ['name' => 'De Cocksdorp', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '53.1550263', 'longitude' => '4.8696559'],
            ['name' => 'De Falom', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2634435', 'longitude' => '6.0077314'],
            ['name' => 'De Glind', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1194102', 'longitude' => '5.5085534'],
            ['name' => 'De Goorn', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6275324', 'longitude' => '4.9449451'],
            ['name' => 'De Groeve', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1110383', 'longitude' => '6.7113367'],
            ['name' => 'De Heen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6103141', 'longitude' => '4.2724967'],
            ['name' => 'De Heurne', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8894094', 'longitude' => '6.4912905'],
            ['name' => 'De Hoef', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.2007451', 'longitude' => '4.8143176'],
            ['name' => 'De Hoeve', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8868001', 'longitude' => '6.0884871'],
            ['name' => 'De Kiel', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8633699', 'longitude' => '6.7316824'],
            ['name' => 'De Klomp', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0476361', 'longitude' => '5.5740299'],
            ['name' => 'De Knipe', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9685087', 'longitude' => '5.9674586'],
            ['name' => 'De Koog', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '53.0962203', 'longitude' => '4.7618406'],
            ['name' => 'De Krim', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.651485', 'longitude' => '6.6280775'],
            ['name' => 'De Kwakel', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2390773', 'longitude' => '4.7939868'],
            ['name' => 'De Lier', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9744488', 'longitude' => '4.2511633'],
            ['name' => 'De Lutte', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3149047', 'longitude' => '6.9874149'],
            ['name' => 'De Meern', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0785873', 'longitude' => '5.0347862'],
            ['name' => 'De Moer', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6255918', 'longitude' => '5.0134146'],
            ['name' => 'De Pol', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.824016', 'longitude' => '6.0781888'],
            ['name' => 'De Punt', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1169407', 'longitude' => '6.6039099'],
            ['name' => 'De Rijp', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5563611', 'longitude' => '4.8468049'],
            ['name' => 'De Schiphorst', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6819564', 'longitude' => '6.2454234'],
            ['name' => 'De Steeg', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0190867', 'longitude' => '6.0597786'],
            ['name' => 'De Tike', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.149723', 'longitude' => '6.0375953'],
            ['name' => 'De Veenhoop', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0980115', 'longitude' => '5.9500655'],
            ['name' => 'De Waal', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '53.0729311', 'longitude' => '4.8201727'],
            ['name' => 'De Weere', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7200612', 'longitude' => '4.9988477'],
            ['name' => 'De Westereen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.255278', 'longitude' => '6.035556'],
            ['name' => 'De Wijk', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6742848', 'longitude' => '6.2922178'],
            ['name' => 'De Wilgen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0995009', 'longitude' => '6.034125'],
            ['name' => 'De Wilp', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1174045', 'longitude' => '6.2527896'],
            ['name' => 'De Woude', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5469212', 'longitude' => '4.7757441'],
            ['name' => 'De Zilk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.3024463', 'longitude' => '4.5432223'],
            ['name' => 'Dearsum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.086491', 'longitude' => '5.7161575'],
            ['name' => 'Dedemsvaart', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.59008', 'longitude' => '6.4530908'],
            ['name' => 'Dedgum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0233306', 'longitude' => '5.4918158'],
            ['name' => 'Deelen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0667189', 'longitude' => '5.8940333'],
            ['name' => 'Deest', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8892306', 'longitude' => '5.6660108'],
            ['name' => 'Deil', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8852281', 'longitude' => '5.2444122'],
            ['name' => 'Deinum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1918429', 'longitude' => '5.7249778'],
            ['name' => 'Delden', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.2599979', 'longitude' => '6.7092109'],
            ['name' => 'Delfgauw', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0091941', 'longitude' => '4.3967708'],
            ['name' => 'Delfstrahuizen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8741795', 'longitude' => '5.8249106'],
            ['name' => 'Delft', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9850245', 'longitude' => '4.3871967'],
            ['name' => 'Delfzijl', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.328067', 'longitude' => '6.9179145'],
            ['name' => 'Delwijnen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.770395', 'longitude' => '5.1879073'],
            ['name' => 'Den Andel', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3929082', 'longitude' => '6.5088277'],
            ['name' => 'Den Bommel', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7152812', 'longitude' => '4.2788659'],
            ['name' => 'Den Burg', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '53.0546266', 'longitude' => '4.7997253'],
            ['name' => 'Den Dolder', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1390592', 'longitude' => '5.2428279'],
            ['name' => 'Den Dungen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6653323', 'longitude' => '5.3717239'],
            ['name' => 'Den Haag', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1097515', 'longitude' => '4.315684'],
            ['name' => 'Den Ham', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4643982', 'longitude' => '6.4942602'],
            ['name' => 'Den Ham', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2740021', 'longitude' => '6.4274379'],
            ['name' => 'Den Helder', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.8896508', 'longitude' => '4.741736'],
            ['name' => 'Den Hoorn', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9995814', 'longitude' => '4.3301033'],
            ['name' => 'Den Hoorn', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '53.0255323', 'longitude' => '4.7511124'],
            ['name' => 'Den Horn', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2271094', 'longitude' => '6.4463151'],
            ['name' => 'Den Hout', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6586088', 'longitude' => '4.8120397'],
            ['name' => 'Den Ilp', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.454533', 'longitude' => '4.9073219'],
            ['name' => 'Den Oever', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.9343779', 'longitude' => '5.0282699'],
            ['name' => 'Den Velde', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6003485', 'longitude' => '6.6914457'],
            ['name' => 'Denekamp', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3753799', 'longitude' => '7.0061799'],
            ['name' => 'Deurne', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4643821', 'longitude' => '5.8420356'],
            ['name' => 'Deurningen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.305278', 'longitude' => '6.874167'],
            ['name' => 'Deurze', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9845549', 'longitude' => '6.6092025'],
            ['name' => 'Deventer', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.2309182', 'longitude' => '6.2457937'],
            ['name' => 'Didam', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9350045', 'longitude' => '6.1558917'],
            ['name' => 'Diemen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3455586', 'longitude' => '4.9854493'],
            ['name' => 'Diepenheim', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.200578', 'longitude' => '6.5579901'],
            ['name' => 'Diepenveen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.2915271', 'longitude' => '6.1485912'],
            ['name' => 'Dieren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0400081', 'longitude' => '6.1036585'],
            ['name' => 'Diessen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4757206', 'longitude' => '5.175417'],
            ['name' => 'Diever', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8547376', 'longitude' => '6.3177419'],
            ['name' => 'Dieverbrug', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.846944', 'longitude' => '6.340833'],
            ['name' => 'Diffelen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5238919', 'longitude' => '6.5586442'],
            ['name' => 'Dijken', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9511305', 'longitude' => '5.710463'],
            ['name' => 'Dinteloord', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6354752', 'longitude' => '4.3710842'],
            ['name' => 'Dinxperlo', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8661469', 'longitude' => '6.4959468'],
            ['name' => 'Diphoorn', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7700627', 'longitude' => '6.8197339'],
            ['name' => 'Dirkshorn', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7494753', 'longitude' => '4.7793944'],
            ['name' => 'Dirksland', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7506355', 'longitude' => '4.0920971'],
            ['name' => 'Dodewaard', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9105136', 'longitude' => '5.6568202'],
            ['name' => 'Doenrade', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9677447', 'longitude' => '5.9064088'],
            ['name' => 'Doesburg', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0253273', 'longitude' => '6.155837'],
            ['name' => 'Doetinchem', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.983626', 'longitude' => '6.2910285'],
            ['name' => 'Doezum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1999099', 'longitude' => '6.2485292'],
            ['name' => 'Dokkum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3132949', 'longitude' => '5.9912638'],
            ['name' => 'Doldersum', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.886922', 'longitude' => '6.2458838'],
            ['name' => 'Domburg', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5634575', 'longitude' => '3.4998639'],
            ['name' => 'Donderen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0956393', 'longitude' => '6.5462217'],
            ['name' => 'Dongen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6156704', 'longitude' => '4.9304565'],
            ['name' => 'Dongjum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2084093', 'longitude' => '5.5431818'],
            ['name' => 'Doniaga', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9056497', 'longitude' => '5.747647'],
            ['name' => 'Donkerbroek', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0173249', 'longitude' => '6.2349711'],
            ['name' => 'Doorn', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0346547', 'longitude' => '5.3456721'],
            ['name' => 'Doornenburg', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8899909', 'longitude' => '5.9996818'],
            ['name' => 'Doornspijk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.4182772', 'longitude' => '5.8176767'],
            ['name' => 'Doorwerth', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9799552', 'longitude' => '5.7998237'],
            ['name' => 'Dordrecht', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.812128968821', 'longitude' => '4.6683770459046'],
            ['name' => 'Dorst', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5906836', 'longitude' => '4.8582707'],
            ['name' => 'Drachten', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1241789', 'longitude' => '6.0959499'],
            ['name' => 'Drachtstercompagnie', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1340722', 'longitude' => '6.1399365'],
            ['name' => 'Dreischor', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.689295', 'longitude' => '3.9831787'],
            ['name' => 'Drempt', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.007799', 'longitude' => '6.1740024'],
            ['name' => 'Dreumel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8505405', 'longitude' => '5.4292507'],
            ['name' => 'Driebergen-Rijsenburg', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0360718', 'longitude' => '5.2778915'],
            ['name' => 'Drieborg', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2060039', 'longitude' => '7.1813281'],
            ['name' => 'Driebruggen', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0440942', 'longitude' => '4.8003904'],
            ['name' => 'Driehuis', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4470055', 'longitude' => '4.6362986'],
            ['name' => 'Driehuizen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5779152', 'longitude' => '4.8073131'],
            ['name' => 'Driel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9621243', 'longitude' => '5.8119397'],
            ['name' => 'Driewegen', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4183279', 'longitude' => '3.8029224'],
            ['name' => 'Driezum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2968837', 'longitude' => '6.045633'],
            ['name' => 'Drijber', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7918146', 'longitude' => '6.5386597'],
            ['name' => 'Drimmelen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7085524', 'longitude' => '4.8034905'],
            ['name' => 'Drogeham', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.201959', 'longitude' => '6.1111271'],
            ['name' => 'Drogteropslagen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6224364', 'longitude' => '6.4977465'],
            ['name' => 'Drongelen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.715221', 'longitude' => '5.0535523'],
            ['name' => 'Dronryp', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1966063', 'longitude' => '5.6449476'],
            ['name' => 'Dronten', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.5254518', 'longitude' => '5.7319345'],
            ['name' => 'Drouwen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9509555', 'longitude' => '6.7973295'],
            ['name' => 'Drouwenermond', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9786094', 'longitude' => '6.9059109'],
            ['name' => 'Drouwenerveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9700625', 'longitude' => '6.8499816'],
            ['name' => 'Drunen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6800524', 'longitude' => '5.122521'],
            ['name' => 'Druten', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8763133', 'longitude' => '5.6055848'],
            ['name' => 'Duiven', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9460046', 'longitude' => '5.9943491'],
            ['name' => 'Duivendrecht', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.332886', 'longitude' => '4.9412022'],
            ['name' => 'Duizel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3689175', 'longitude' => '5.2966333'],
            ['name' => 'Dussen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7300853', 'longitude' => '4.9636688'],
            ['name' => 'Dwingeloo', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8353557', 'longitude' => '6.3658171'],
            ['name' => 'Eagum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1306799', 'longitude' => '5.8290237'],
            ['name' => 'Earnewâld', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.13121', 'longitude' => '5.94211'],
            ['name' => 'Easterein', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0972592', 'longitude' => '5.6189034'],
            ['name' => 'Easterlittens', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1353215', 'longitude' => '5.6501712'],
            ['name' => 'Eastermar', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1768959', 'longitude' => '6.0572678'],
            ['name' => 'Easterwierrum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1100959', 'longitude' => '5.7324943'],
            ['name' => 'Echt', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0883636', 'longitude' => '5.8998456'],
            ['name' => 'Echteld', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9090624', 'longitude' => '5.4987853'],
            ['name' => 'Echten', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8765088', 'longitude' => '5.7952089'],
            ['name' => 'Echten', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7120531', 'longitude' => '6.3989238'],
            ['name' => 'Echtenerbrug', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8733749', 'longitude' => '5.822319'],
            ['name' => 'Eck en Wiel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9703135', 'longitude' => '5.4566052'],
            ['name' => 'Eckelrade', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8036588', 'longitude' => '5.7646006'],
            ['name' => 'Edam', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5126367', 'longitude' => '5.0491819'],
            ['name' => 'Ede', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0641306', 'longitude' => '5.7020638'],
            ['name' => 'Ederveen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0628171', 'longitude' => '5.5789161'],
            ['name' => 'Ee', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3304259', 'longitude' => '6.1008417'],
            ['name' => 'Eede', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2468297', 'longitude' => '3.4431473'],
            ['name' => 'Eefde', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1640328', 'longitude' => '6.2314647'],
            ['name' => 'Eelde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1331083', 'longitude' => '6.564273'],
            ['name' => 'Eelderwolde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1787103', 'longitude' => '6.5425821'],
            ['name' => 'Eemdijk', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.2540881', 'longitude' => '5.3304132'],
            ['name' => 'Eemnes', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.2537461', 'longitude' => '5.2612754'],
            ['name' => 'Eemshaven', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.4475', 'longitude' => '6.801389'],
            ['name' => 'Een', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0744772', 'longitude' => '6.393004'],
            ['name' => 'Een West', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0844152', 'longitude' => '6.3392795'],
            ['name' => 'Eenrum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3646973', 'longitude' => '6.4610716'],
            ['name' => 'Eenum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3394215', 'longitude' => '6.7798369'],
            ['name' => 'Eerbeek', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1031259', 'longitude' => '6.0600069'],
            ['name' => 'Eersel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3578078', 'longitude' => '5.3159125'],
            ['name' => 'Eerste Exloërmond', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.95', 'longitude' => '6.9666667'],
            ['name' => 'Ees', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9082324', 'longitude' => '6.8061317'],
            ['name' => 'Eesergroen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.886185', 'longitude' => '6.7764114'],
            ['name' => 'Eeserveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.863745', 'longitude' => '6.7605608'],
            ['name' => 'Eesterga', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.868055', 'longitude' => '5.7283961'],
            ['name' => 'Eesveen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.8243647', 'longitude' => '6.142197'],
            ['name' => 'Eethen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7330603', 'longitude' => '5.0525521'],
            ['name' => 'Eext', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0177945', 'longitude' => '6.7357844'],
            ['name' => 'Eexterveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0523249', 'longitude' => '6.8040642'],
            ['name' => 'Eexterveensche kanaal', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0592081', 'longitude' => '6.831961'],
            ['name' => 'Eexterzandvoort', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0324155', 'longitude' => '6.7867326'],
            ['name' => 'Egchel', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.3134105', 'longitude' => '5.9713597'],
            ['name' => 'Egmond aan Den Hoef', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6209748', 'longitude' => '4.6531215'],
            ['name' => 'Egmond aan Zee', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6186114', 'longitude' => '4.6302431'],
            ['name' => 'Egmond-Binnen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5938149', 'longitude' => '4.6560387'],
            ['name' => 'Eibergen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0768461', 'longitude' => '6.6745884'],
            ['name' => 'Eijsden', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.7773424', 'longitude' => '5.7077516'],
            ['name' => 'Eindhoven', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4403803', 'longitude' => '5.4092813'],
            ['name' => 'Einighausen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0022236', 'longitude' => '5.8266196'],
            ['name' => 'Ekehaar', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9530557', 'longitude' => '6.6027332'],
            ['name' => 'Elahuizen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9255427', 'longitude' => '5.5416776'],
            ['name' => 'Elburg', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.4513173', 'longitude' => '5.8663213'],
            ['name' => 'Eldersloo', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9650281', 'longitude' => '6.6177493'],
            ['name' => 'Eleveld', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9576059', 'longitude' => '6.5822239'],
            ['name' => 'Elim', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6813088', 'longitude' => '6.5800537'],
            ['name' => 'Elkenrade', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8410995', 'longitude' => '5.9183908'],
            ['name' => 'Ell', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2201477', 'longitude' => '5.7950699'],
            ['name' => 'Ellecom', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0317786', 'longitude' => '6.0874534'],
            ['name' => 'Ellemeet', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.7297274', 'longitude' => '3.8158588'],
            ['name' => 'Ellertshaar', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8930072', 'longitude' => '6.737203'],
            ['name' => 'Ellewoutsdijk', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3891882', 'longitude' => '3.8160041'],
            ['name' => 'Elp', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8813809', 'longitude' => '6.6456093'],
            ['name' => 'Elsendorp', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5807827', 'longitude' => '5.7692663'],
            ['name' => 'Elshout', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.70193', 'longitude' => '5.1421528'],
            ['name' => 'Elsloo', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9484656', 'longitude' => '5.7696738'],
            ['name' => 'Elsloo', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9405589', 'longitude' => '6.2378214'],
            ['name' => 'Elspeet', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2924294', 'longitude' => '5.7876983'],
            ['name' => 'Elst', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9029351', 'longitude' => '5.8484157'],
            ['name' => 'Elst', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '51.9868436', 'longitude' => '5.483581'],
            ['name' => 'Emmeloord', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.716881', 'longitude' => '5.7906803'],
            ['name' => 'Emmen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7351959', 'longitude' => '6.9020733'],
            ['name' => 'Emmer-Compascuum', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8117839', 'longitude' => '7.0457254'],
            ['name' => 'Empe', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1552704', 'longitude' => '6.1410918'],
            ['name' => 'Emst', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.3142226', 'longitude' => '5.9752263'],
            ['name' => 'Engwierum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3199914', 'longitude' => '6.1366541'],
            ['name' => 'Enkhuizen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7195107', 'longitude' => '5.2746228'],
            ['name' => 'Ens', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.636582', 'longitude' => '5.8271288'],
            ['name' => 'Enschede', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.2032474', 'longitude' => '6.7939971'],
            ['name' => 'Enspijk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8834486', 'longitude' => '5.2113753'],
            ['name' => 'Enter', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.294847', 'longitude' => '6.5780796'],
            ['name' => 'Enumatil', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2162222', 'longitude' => '6.4073857'],
            ['name' => 'Epe', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.3727312', 'longitude' => '5.9282704'],
            ['name' => 'Epen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.7748368', 'longitude' => '5.9137339'],
            ['name' => 'Eppenhuizen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3812944', 'longitude' => '6.6968944'],
            ['name' => 'Epse', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2250088', 'longitude' => '6.2020898'],
            ['name' => 'Erica', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7103574', 'longitude' => '6.9281865'],
            ['name' => 'Erichem', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8999593', 'longitude' => '5.3486729'],
            ['name' => 'Erlecom', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8480833', 'longitude' => '5.9612034'],
            ['name' => 'Erm', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.75', 'longitude' => '6.816667'],
            ['name' => 'Ermelo', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.3038053', 'longitude' => '5.5903572'],
            ['name' => 'Erp', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6015073', 'longitude' => '5.6062082'],
            ['name' => 'Esbeek', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4622478', 'longitude' => '5.1370682'],
            ['name' => 'Esch', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.611461', 'longitude' => '5.2901588'],
            ['name' => 'Escharen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7411436', 'longitude' => '5.7536682'],
            ['name' => 'Espel', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.724601', 'longitude' => '5.6419913'],
            ['name' => 'Est', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8519987', 'longitude' => '5.3127915'],
            ['name' => 'Etten', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9158139', 'longitude' => '6.3387627'],
            ['name' => 'Etten-Leur', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5585918', 'longitude' => '4.6155138'],
            ['name' => 'Europoort', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.943333', 'longitude' => '4.1425'],
            ['name' => 'Eursinge', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8372288', 'longitude' => '6.6069745'],
            ['name' => 'Everdingen', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '51.9651631', 'longitude' => '5.1556903'],
            ['name' => 'Evertsoord', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4035422', 'longitude' => '5.9583872'],
            ['name' => 'Ewijk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.869987', 'longitude' => '5.7374579'],
            ['name' => 'Exloërveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9', 'longitude' => '6.9'],
            ['name' => 'Exloo', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8826954', 'longitude' => '6.8648949'],
            ['name' => 'Exmorra', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.055539', 'longitude' => '5.464973'],
            ['name' => 'Eygelshoven', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8920268', 'longitude' => '6.0591374'],
            ['name' => 'Eys', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8257683', 'longitude' => '5.9349048'],
            ['name' => 'Ezinge', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3109973', 'longitude' => '6.4398085'],
            ['name' => 'Farmsum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3230048', 'longitude' => '6.92796'],
            ['name' => 'Feanwâlden', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.233333', 'longitude' => '6'],
            ['name' => 'Feerwerd', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.306512', 'longitude' => '6.4660335'],
            ['name' => 'Feinsum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2782673', 'longitude' => '5.7549925'],
            ['name' => 'Ferwert', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3377628', 'longitude' => '5.824424'],
            ['name' => 'Ferwoude', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0057009', 'longitude' => '5.4332717'],
            ['name' => 'Fijnaart', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6364799', 'longitude' => '4.4731556'],
            ['name' => 'Finsterwolde', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1979816', 'longitude' => '7.0854038'],
            ['name' => 'Firdgum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2485421', 'longitude' => '5.5601505'],
            ['name' => 'Fleringen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3806059', 'longitude' => '6.8048226'],
            ['name' => 'Fluitenberg', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7360087', 'longitude' => '6.4520253'],
            ['name' => 'Fochteloo', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.985614', 'longitude' => '6.3385027'],
            ['name' => 'Follega', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8862034', 'longitude' => '5.7361296'],
            ['name' => 'Folsgare', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0377002', 'longitude' => '5.6045421'],
            ['name' => 'Formerum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3898535', 'longitude' => '5.3098956'],
            ['name' => 'Foudgum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3451929', 'longitude' => '5.9416273'],
            ['name' => 'Foxhol', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1687067', 'longitude' => '6.7186336'],
            ['name' => 'Foxwolde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1522318', 'longitude' => '6.450822'],
            ['name' => 'Franeker', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1950854', 'longitude' => '5.5287618'],
            ['name' => 'Frederiksoord', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8434333', 'longitude' => '6.1838777'],
            ['name' => 'Friens', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0994661', 'longitude' => '5.800429'],
            ['name' => 'Frieschepalen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1096648', 'longitude' => '6.2058479'],
            ['name' => 'Froombosch', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1940672', 'longitude' => '6.7802855'],
            ['name' => 'Gaanderen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9302044', 'longitude' => '6.3477531'],
            ['name' => 'Gaast', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0163297', 'longitude' => '5.409823'],
            ['name' => 'Gaastmeer', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9645319', 'longitude' => '5.5433936'],
            ['name' => 'Galder', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5142098', 'longitude' => '4.7741483'],
            ['name' => 'Gameren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8021249', 'longitude' => '5.2071399'],
            ['name' => 'Gapinge', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5438497', 'longitude' => '3.6242172'],
            ['name' => 'Garderen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2329632', 'longitude' => '5.7148144'],
            ['name' => 'Garmerwolde', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2486932', 'longitude' => '6.6482078'],
            ['name' => 'Garminge', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8196509', 'longitude' => '6.6236719'],
            ['name' => 'Garnwerd', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3041279', 'longitude' => '6.4927435'],
            ['name' => 'Garrelsweer', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3110984', 'longitude' => '6.7695588'],
            ['name' => 'Garsthuizen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3685301', 'longitude' => '6.7128526'],
            ['name' => 'Garyp', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1673127', 'longitude' => '5.9703906'],
            ['name' => 'Gassel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7404991', 'longitude' => '5.7805781'],
            ['name' => 'Gasselte', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9712794', 'longitude' => '6.7878789'],
            ['name' => 'Gasselternijveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9863205', 'longitude' => '6.8460424'],
            ['name' => 'Gasselternijveenschemond', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9950118', 'longitude' => '6.8973968'],
            ['name' => 'Gastel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.2850098', 'longitude' => '5.5564143'],
            ['name' => 'Gasteren', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0359552', 'longitude' => '6.6630831'],
            ['name' => 'Gauw', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0585683', 'longitude' => '5.7140367'],
            ['name' => 'Geelbroek', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9504715', 'longitude' => '6.572175'],
            ['name' => 'Geerdijk', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.473871', 'longitude' => '6.5361971'],
            ['name' => 'Geersdijk', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5646664', 'longitude' => '3.7706136'],
            ['name' => 'Geertruidenberg', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7023659', 'longitude' => '4.8499781'],
            ['name' => 'Geervliet', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8613451', 'longitude' => '4.2608302'],
            ['name' => 'Gees', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7495746', 'longitude' => '6.6910798'],
            ['name' => 'Geesbrug', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.727147', 'longitude' => '6.6343282'],
            ['name' => 'Geesteren', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4195673', 'longitude' => '6.7367375'],
            ['name' => 'Geesteren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1388797', 'longitude' => '6.5258544'],
            ['name' => 'Geeuwenbrug', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.872778', 'longitude' => '6.370278'],
            ['name' => 'Geffen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7377855', 'longitude' => '5.4582737'],
            ['name' => 'Geldermalsen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8820038', 'longitude' => '5.2910872'],
            ['name' => 'Gelderswoude', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0909366', 'longitude' => '4.5310052'],
            ['name' => 'Geldrop', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4331289', 'longitude' => '5.5641591'],
            ['name' => 'Geleen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0099381', 'longitude' => '5.7927714'],
            ['name' => 'Gellicum', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8769615', 'longitude' => '5.1557083'],
            ['name' => 'Gelselaar', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1701382', 'longitude' => '6.5244158'],
            ['name' => 'Gemert', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5632604', 'longitude' => '5.7083093'],
            ['name' => 'Gemonde', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6121094', 'longitude' => '5.3724606'],
            ['name' => 'Genderen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7359282', 'longitude' => '5.0894323'],
            ['name' => 'Gendringen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8733236', 'longitude' => '6.3773066'],
            ['name' => 'Gendt', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8746119', 'longitude' => '5.9732173'],
            ['name' => 'Genemuiden', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6191047', 'longitude' => '6.0523908'],
            ['name' => 'Gennep', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.6978545', 'longitude' => '5.9726751'],
            ['name' => 'Gerkesklooster', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2411194', 'longitude' => '6.2074842'],
            ['name' => 'Gersloot', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0046927', 'longitude' => '5.96085'],
            ['name' => 'Geulle', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9219779', 'longitude' => '5.7493883'],
            ['name' => 'Geysteren', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.550566', 'longitude' => '6.0499585'],
            ['name' => 'Giesbeek', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9937389', 'longitude' => '6.0707844'],
            ['name' => 'Giessen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7906305', 'longitude' => '5.030891'],
            ['name' => 'Giessenburg', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8503556', 'longitude' => '4.8906273'],
            ['name' => 'Gieten', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0052661', 'longitude' => '6.7634062'],
            ['name' => 'Gieterveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0252696', 'longitude' => '6.8358863'],
            ['name' => 'Giethmen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.488687', 'longitude' => '6.4107738'],
            ['name' => 'Giethoorn', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.7401779', 'longitude' => '6.0779779'],
            ['name' => 'Gilze', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5442814', 'longitude' => '4.9413872'],
            ['name' => 'Ginnum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3225979', 'longitude' => '5.8745555'],
            ['name' => 'Glane', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.233839', 'longitude' => '7.0033132'],
            ['name' => 'Glas', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '52.9676555', 'longitude' => '6.965779'],
            ['name' => 'Glimmen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1407193', 'longitude' => '6.62846'],
            ['name' => 'Godlinze', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.372001', 'longitude' => '6.8132272'],
            ['name' => 'Goedereede', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8180728', 'longitude' => '3.9773845'],
            ['name' => 'Goënga', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.05', 'longitude' => '5.7'],
            ['name' => 'Goëngahuizen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0833333', 'longitude' => '5.8833333'],
            ['name' => 'Goes', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5208686', 'longitude' => '3.9135898'],
            ['name' => 'Goingarijp', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0101991', 'longitude' => '5.7705574'],
            ['name' => 'Goirle', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5297465', 'longitude' => '5.090052'],
            ['name' => 'Goor', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.2473496', 'longitude' => '6.6049089'],
            ['name' => 'Gorinchem', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8336817', 'longitude' => '4.9937947'],
            ['name' => 'Gorredijk', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.003762', 'longitude' => '6.0648636'],
            ['name' => 'Gorssel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.201424', 'longitude' => '6.2011394'],
            ['name' => 'Gouda', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0056974', 'longitude' => '4.677305'],
            ['name' => 'Gouderak', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9840209', 'longitude' => '4.6772369'],
            ['name' => 'Goudriaan', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9025271', 'longitude' => '4.9006544'],
            ['name' => 'Goudswaard', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7935836', 'longitude' => '4.277584'],
            ['name' => 'Goutum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.17842', 'longitude' => '5.8069262'],
            ['name' => 'Graauw', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3301724', 'longitude' => '4.1047304'],
            ['name' => 'Grafhorst', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5806421', 'longitude' => '5.9337653'],
            ['name' => 'Graft', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5622696', 'longitude' => '4.832044'],
            ['name' => 'Gramsbergen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6112646', 'longitude' => '6.674114'],
            ['name' => 'Grashoek', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.3599859', 'longitude' => '5.9416989'],
            ['name' => 'Grathem', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1941673', 'longitude' => '5.8575731'],
            ['name' => 'Grave', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7589248', 'longitude' => '5.7383579'],
            ['name' => 'Greonterp', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0155037', 'longitude' => '5.5190502'],
            ['name' => 'Grevenbicht', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0378003', 'longitude' => '5.774008'],
            ['name' => 'Griendtsveen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4421994', 'longitude' => '5.8912113'],
            ['name' => 'Grijpskerk', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2636135', 'longitude' => '6.306376'],
            ['name' => 'Grijpskerke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5336858', 'longitude' => '3.5624386'],
            ['name' => 'Groede', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3787644', 'longitude' => '3.5065781'],
            ['name' => 'Groenekan', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1235451', 'longitude' => '5.1526802'],
            ['name' => 'Groeningen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6096284', 'longitude' => '5.9968846'],
            ['name' => 'Groenlo', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.029972', 'longitude' => '6.6565035'],
            ['name' => 'Groesbeek', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7599961', 'longitude' => '5.950957'],
            ['name' => 'Groessen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9319086', 'longitude' => '6.0291449'],
            ['name' => 'Groet', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7220044', 'longitude' => '4.6670183'],
            ['name' => 'Grolloo', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9347299', 'longitude' => '6.6725846'],
            ['name' => 'Groningen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.241352', 'longitude' => '6.5358827'],
            ['name' => 'Gronsveld', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8093304', 'longitude' => '5.7316401'],
            ['name' => 'Groot-Ammers', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9246393', 'longitude' => '4.8253021'],
            ['name' => 'Grootebroek', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6982227', 'longitude' => '5.2229184'],
            ['name' => 'Grootegast', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2111322', 'longitude' => '6.2745889'],
            ['name' => 'Grootschermer', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5821507', 'longitude' => '4.849897'],
            ['name' => 'Grou', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0949487', 'longitude' => '5.8388679'],
            ['name' => 'Grubbenvorst', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4199823', 'longitude' => '6.1448144'],
            ['name' => 'Gulpen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8155841', 'longitude' => '5.8914093'],
            ['name' => 'Guttecoven', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0135741', 'longitude' => '5.8177077'],
            ['name' => 'Gytsjerk', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2410241', 'longitude' => '5.8907254'],
            ['name' => 'Haaften', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8176296', 'longitude' => '5.2116242'],
            ['name' => 'Haaksbergen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.1679244', 'longitude' => '6.7358316'],
            ['name' => 'Haalderen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8860922', 'longitude' => '5.92783'],
            ['name' => 'Haaren', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6021331', 'longitude' => '5.2267124'],
            ['name' => 'Haarle', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4024861', 'longitude' => '6.8402643'],
            ['name' => 'Haarlem', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3573351', 'longitude' => '4.6643064'],
            ['name' => 'Haarlemmerliede', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3885691', 'longitude' => '4.6895554'],
            ['name' => 'Haarlo', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.111698', 'longitude' => '6.5803627'],
            ['name' => 'Haarsteeg', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7102766', 'longitude' => '5.1984482'],
            ['name' => 'Haarzuilens', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1211155', 'longitude' => '4.998104'],
            ['name' => 'Haastrecht', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.998047', 'longitude' => '4.7773595'],
            ['name' => 'Haelen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2359716', 'longitude' => '5.9549078'],
            ['name' => 'Hagestein', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '51.9806962', 'longitude' => '5.1222922'],
            ['name' => 'Haghorst', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4959221', 'longitude' => '5.2069552'],
            ['name' => 'Haler', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1880645', 'longitude' => '5.7800231'],
            ['name' => 'Halfweg', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3819918', 'longitude' => '4.7538293'],
            ['name' => 'Hall', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1119999', 'longitude' => '6.1016524'],
            ['name' => 'Halle', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9904752', 'longitude' => '6.4288122'],
            ['name' => 'Hallum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3051209', 'longitude' => '5.784383'],
            ['name' => 'Halsteren', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.528771', 'longitude' => '4.2692644'],
            ['name' => 'Handel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.579495', 'longitude' => '5.7137118'],
            ['name' => 'Hank', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.734558', 'longitude' => '4.8959349'],
            ['name' => 'Hansweert', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4491458', 'longitude' => '4.0043985'],
            ['name' => 'Hantum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3625326', 'longitude' => '5.9649229'],
            ['name' => 'Hantumeruitburen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3599912', 'longitude' => '6.0026793'],
            ['name' => 'Hantumhuizen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3723979', 'longitude' => '5.9977785'],
            ['name' => 'Hapert', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3685373', 'longitude' => '5.2558944'],
            ['name' => 'Haps', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6896523', 'longitude' => '5.8625696'],
            ['name' => 'Harbrinkhoek', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3850724', 'longitude' => '6.7205855'],
            ['name' => 'Hardenberg', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5791731', 'longitude' => '6.6020617'],
            ['name' => 'Harderwijk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.3477539', 'longitude' => '5.6480207'],
            ['name' => 'Hardinxveld-Giessendam', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8434743', 'longitude' => '4.8225236'],
            ['name' => 'Haren', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.8014577', 'longitude' => '5.5849108'],
            ['name' => 'Haren', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.179346', 'longitude' => '6.6300449'],
            ['name' => 'Harfsen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2072171', 'longitude' => '6.2973588'],
            ['name' => 'Harich', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9024442', 'longitude' => '5.5636659'],
            ['name' => 'Haringhuizen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7730739', 'longitude' => '4.8287535'],
            ['name' => 'Harkema', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1848919', 'longitude' => '6.1379033'],
            ['name' => 'Harkstede', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2138533', 'longitude' => '6.7004451'],
            ['name' => 'Harlingen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1633047', 'longitude' => '5.4568733'],
            ['name' => 'Harmelen', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0881698', 'longitude' => '4.9632883'],
            ['name' => 'Harreveld', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9802834', 'longitude' => '6.5144451'],
            ['name' => 'Harskamp', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1348693', 'longitude' => '5.7495058'],
            ['name' => 'Hartwerd', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0681155', 'longitude' => '5.5682032'],
            ['name' => 'Haskerdijken', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9927516', 'longitude' => '5.8820568'],
            ['name' => 'Haskerhorne', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9533826', 'longitude' => '5.8293375'],
            ['name' => 'Hasselt', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5945065', 'longitude' => '6.1004927'],
            ['name' => 'Hattem', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.4827273', 'longitude' => '6.0522814'],
            ['name' => 'Hattemerbroek', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.4740221', 'longitude' => '6.0225654'],
            ['name' => 'Haule', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0365305', 'longitude' => '6.3046863'],
            ['name' => 'Haulerwijk', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0653054', 'longitude' => '6.3319233'],
            ['name' => 'Hauwert', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7194003', 'longitude' => '5.1242614'],
            ['name' => 'Havelte', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7712587', 'longitude' => '6.23594'],
            ['name' => 'Havelterberg', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7730409', 'longitude' => '6.176729'],
            ['name' => 'Hazerswoude Dorp', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0968416', 'longitude' => '4.5845985'],
            ['name' => 'Hazerswoude Rijndijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.129167', 'longitude' => '4.593056'],
            ['name' => 'Hedel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7460077', 'longitude' => '5.2600561'],
            ['name' => 'Hee', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3755111', 'longitude' => '5.255395'],
            ['name' => 'Heeg', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9715521', 'longitude' => '5.605224'],
            ['name' => 'Heel', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1773069', 'longitude' => '5.8974233'],
            ['name' => 'Heelsum', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9821438', 'longitude' => '5.752274'],
            ['name' => 'Heelweg', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.971667', 'longitude' => '6.465556'],
            ['name' => 'Heemserveen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.586265', 'longitude' => '6.5806667'],
            ['name' => 'Heemskerk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5167888', 'longitude' => '4.6148846'],
            ['name' => 'Heemstede', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3609123', 'longitude' => '4.6070824'],
            ['name' => 'Heenvliet', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8651667', 'longitude' => '4.2431951'],
            ['name' => 'Heerde', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.3909176', 'longitude' => '6.049638'],
            ['name' => 'Heerenveen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9675745', 'longitude' => '5.9402995'],
            ['name' => 'Heerewaarden', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8173181', 'longitude' => '5.3930495'],
            ['name' => 'Heerhugowaard', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6450591', 'longitude' => '4.8201698'],
            ['name' => 'Heerjansdam', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8359184', 'longitude' => '4.5656402'],
            ['name' => 'Heerle', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5195961', 'longitude' => '4.3606999'],
            ['name' => 'Heerlen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8449365', 'longitude' => '6.0064879'],
            ['name' => 'Heesch', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7317098', 'longitude' => '5.5278266'],
            ['name' => 'Heesselt', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8134984', 'longitude' => '5.3471298'],
            ['name' => 'Heeswijk-Dinther', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.650278', 'longitude' => '5.475'],
            ['name' => 'Heeten', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3326062', 'longitude' => '6.2815599'],
            ['name' => 'Heeze', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3809718', 'longitude' => '5.5758263'],
            ['name' => 'Hegebeintum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3368943', 'longitude' => '5.8503137'],
            ['name' => 'Hegelsom', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4342209', 'longitude' => '6.0229257'],
            ['name' => 'Hei- en Boeicop', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9446455', 'longitude' => '5.0819124'],
            ['name' => 'Heibloem', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.3007315', 'longitude' => '5.8957599'],
            ['name' => 'Heide', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.5049224', 'longitude' => '5.9503411'],
            ['name' => 'Heijen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.674561', 'longitude' => '5.9788072'],
            ['name' => 'Heijenrath', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.7761248', 'longitude' => '5.8742237'],
            ['name' => 'Heijningen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6558653', 'longitude' => '4.4125141'],
            ['name' => 'Heikant', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2522521', 'longitude' => '4.0342834'],
            ['name' => 'Heilig Landstichting', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8144753', 'longitude' => '5.8893539'],
            ['name' => 'Heiligerlee', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1549624', 'longitude' => '7.0118901'],
            ['name' => 'Heiloo', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6047859', 'longitude' => '4.6896145'],
            ['name' => 'Heinenoord', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.827373', 'longitude' => '4.4833706'],
            ['name' => 'Heinkenszand', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4731889', 'longitude' => '3.814473'],
            ['name' => 'Heino', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4338808', 'longitude' => '6.2328879'],
            ['name' => 'Hekelingen', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8254264', 'longitude' => '4.3447884'],
            ['name' => 'Hekendorp', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.014957', 'longitude' => '4.8100511'],
            ['name' => 'Helden', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.319895', 'longitude' => '6.0003768'],
            ['name' => 'Helenaveen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3907101', 'longitude' => '5.917854'],
            ['name' => 'Hellendoorn', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3870446', 'longitude' => '6.4542947'],
            ['name' => 'Hellevoetsluis', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8390401', 'longitude' => '4.1771015'],
            ['name' => 'Hellouw', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8277306', 'longitude' => '5.1774625'],
            ['name' => 'Hellum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.238146', 'longitude' => '6.8380764'],
            ['name' => 'Helmond', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4873818', 'longitude' => '5.6960332'],
            ['name' => 'Helvoirt', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.630874', 'longitude' => '5.2301204'],
            ['name' => 'Hem', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.661111', 'longitude' => '5.183056'],
            ['name' => 'Hemelum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.880709', 'longitude' => '5.4560155'],
            ['name' => 'Hemmen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9342706', 'longitude' => '5.6999306'],
            ['name' => 'Hempens', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.178766', 'longitude' => '5.8378606'],
            ['name' => 'Hemrik', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0316772', 'longitude' => '6.1379988'],
            ['name' => 'Hendrik-Ido-Ambacht', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8319652', 'longitude' => '4.6481189'],
            ['name' => 'Hengelo', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0520215', 'longitude' => '6.3113901'],
            ['name' => 'Hengelo', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.2987709', 'longitude' => '6.8038277'],
            ['name' => 'Hengevelde', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.1973319', 'longitude' => '6.6395278'],
            ['name' => 'Hengstdijk', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.344126', 'longitude' => '3.9959942'],
            ['name' => 'Hensbroek', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6581914', 'longitude' => '4.8848386'],
            ['name' => 'Herbaijum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1848118', 'longitude' => '5.4954675'],
            ['name' => 'Herkenbosch', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1564244', 'longitude' => '6.0584854'],
            ['name' => 'Herkingen', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7102808', 'longitude' => '4.0879282'],
            ['name' => 'Hernen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8339481', 'longitude' => '5.6805759'],
            ['name' => 'Herpen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7719286', 'longitude' => '5.6419812'],
            ['name' => 'Herten', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.181315', 'longitude' => '5.9624494'],
            ['name' => 'Hertme', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3201799', 'longitude' => '6.7601777'],
            ['name' => 'Herveld', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9030519', 'longitude' => '5.7536219'],
            ['name' => 'Herwen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8871911', 'longitude' => '6.1022394'],
            ['name' => 'Herwijnen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8266984', 'longitude' => '5.1296092'],
            ['name' => 'Heteren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9599741', 'longitude' => '5.7509005'],
            ['name' => 'Heukelom', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5758107', 'longitude' => '5.154778'],
            ['name' => 'Heukelum', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8715098', 'longitude' => '5.0740528'],
            ['name' => 'Heumen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7645323', 'longitude' => '5.8431502'],
            ['name' => 'Heurne', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.014433', 'longitude' => '6.4405166'],
            ['name' => 'Heusden', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3828656', 'longitude' => '5.7649501'],
            ['name' => 'Heythuysen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2474835', 'longitude' => '5.9014274'],
            ['name' => 'Hezingen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.44141', 'longitude' => '6.8567959'],
            ['name' => 'Hiaure', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3472454', 'longitude' => '5.9730214'],
            ['name' => 'Hichtum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0813543', 'longitude' => '5.525951'],
            ['name' => 'Hidaard', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0794605', 'longitude' => '5.6032291'],
            ['name' => 'Hierden', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.3567091', 'longitude' => '5.676924'],
            ['name' => 'Hieslum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0083208', 'longitude' => '5.4885496'],
            ['name' => 'Hijken', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8954729', 'longitude' => '6.4980439'],
            ['name' => 'Hijum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2905323', 'longitude' => '5.7665838'],
            ['name' => 'Hilaard', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1649603', 'longitude' => '5.7117022'],
            ['name' => 'Hillegom', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.2996272', 'longitude' => '4.572175'],
            ['name' => 'Hilvarenbeek', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4856827', 'longitude' => '5.1384062'],
            ['name' => 'Hilversum', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2284437', 'longitude' => '5.198227'],
            ['name' => 'Hindeloopen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9426846', 'longitude' => '5.4012542'],
            ['name' => 'Hinnaard', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1125561', 'longitude' => '5.6353678'],
            ['name' => 'Hippolytushoef', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.9076257', 'longitude' => '4.9628723'],
            ['name' => 'Hitzum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1661334', 'longitude' => '5.5195989'],
            ['name' => 'Hobrede', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5446616', 'longitude' => '4.9802415'],
            ['name' => 'Hoedekenskerke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.424627', 'longitude' => '3.9130838'],
            ['name' => 'Hoek', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3116932', 'longitude' => '3.7807246'],
            ['name' => 'Hoek van Holland', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9806322', 'longitude' => '4.1341847'],
            ['name' => 'Hoenderloo', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0829795', 'longitude' => '5.8597576'],
            ['name' => 'Hoensbroek', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.911513', 'longitude' => '5.9303478'],
            ['name' => 'Hoenzadriel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7541878', 'longitude' => '5.3293322'],
            ['name' => 'Hoevelaken', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1723953', 'longitude' => '5.4642877'],
            ['name' => 'Hoeven', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5791978', 'longitude' => '4.5839864'],
            ['name' => 'Hoge Hexel', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3963222', 'longitude' => '6.5641148'],
            ['name' => 'Hollandsche Rading', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1770657', 'longitude' => '5.1853519'],
            ['name' => 'Hollandscheveld', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7051845', 'longitude' => '6.5394136'],
            ['name' => 'Hollum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.4393987', 'longitude' => '5.639648'],
            ['name' => 'Holsloot', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7282157', 'longitude' => '6.8023629'],
            ['name' => 'Holten', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.282724', 'longitude' => '6.4222585'],
            ['name' => 'Holthees', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5740303', 'longitude' => '6.0084241'],
            ['name' => 'Holtheme', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6132395', 'longitude' => '6.6916399'],
            ['name' => 'Holthone', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6412029', 'longitude' => '6.6841063'],
            ['name' => 'Holtum', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0484812', 'longitude' => '5.8240233'],
            ['name' => 'Holwerd', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3683775', 'longitude' => '5.9005378'],
            ['name' => 'Holwierde', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3582111', 'longitude' => '6.8715636'],
            ['name' => 'Hommerts', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.981679', 'longitude' => '5.6501505'],
            ['name' => 'Homoet', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.933841', 'longitude' => '5.79026'],
            ['name' => 'Honselersdijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52', 'longitude' => '4.233333'],
            ['name' => 'Hoofddorp', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2960432', 'longitude' => '4.6638765'],
            ['name' => 'Hoofdplaat', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3697876', 'longitude' => '3.6615801'],
            ['name' => 'Hoog Soeren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.205141', 'longitude' => '5.8655143'],
            ['name' => 'Hoog-Keppel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.005582', 'longitude' => '6.2038641'],
            ['name' => 'Hoogblokland', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8744633', 'longitude' => '4.9753367'],
            ['name' => 'Hooge Mierde', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3894095', 'longitude' => '5.1287338'],
            ['name' => 'Hooge Zwaluwe', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6883234', 'longitude' => '4.7426213'],
            ['name' => 'Hoogeloon', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.396699', 'longitude' => '5.2684294'],
            ['name' => 'Hoogenweg', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5667895', 'longitude' => '6.6617967'],
            ['name' => 'Hoogerheide', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4242798', 'longitude' => '4.3236734'],
            ['name' => 'Hoogersmilde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9072524', 'longitude' => '6.3982293'],
            ['name' => 'Hoogeveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7140571', 'longitude' => '6.4183299'],
            ['name' => 'Hoogezand', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.130147', 'longitude' => '6.7834293'],
            ['name' => 'Hooghalen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9210493', 'longitude' => '6.5398545'],
            ['name' => 'Hoogkarspel', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6925934', 'longitude' => '5.1652989'],
            ['name' => 'Hoogland', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1842738', 'longitude' => '5.3746083'],
            ['name' => 'Hooglanderveen', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1893644', 'longitude' => '5.4283866'],
            ['name' => 'Hoogmade', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1688532', 'longitude' => '4.5828795'],
            ['name' => 'Hoogvliet', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8716399', 'longitude' => '4.3725491'],
            ['name' => 'Hoogwoud', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7165189', 'longitude' => '4.9345332'],
            ['name' => 'Hoorn', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6498702', 'longitude' => '5.089475'],
            ['name' => 'Hoorn', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3970134', 'longitude' => '5.3436161'],
            ['name' => 'Hoornaar', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8818928', 'longitude' => '4.9446089'],
            ['name' => 'Hoornsterzwaag', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9983239', 'longitude' => '6.1723081'],
            ['name' => 'Horn', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2100669', 'longitude' => '5.9472027'],
            ['name' => 'Hornhuizen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3883106', 'longitude' => '6.3597681'],
            ['name' => 'Horssen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8551824', 'longitude' => '5.609271'],
            ['name' => 'Horst', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4503945', 'longitude' => '6.0514924'],
            ['name' => 'Houten', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0335876', 'longitude' => '5.169201'],
            ['name' => 'Houtigehage', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1532187', 'longitude' => '6.143244'],
            ['name' => 'Houwerzijl', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3358028', 'longitude' => '6.3412882'],
            ['name' => 'Huijbergen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4330637', 'longitude' => '4.3779637'],
            ['name' => 'Huis ter Heide', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1119467', 'longitude' => '5.2539372'],
            ['name' => 'Huis ter Heide', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0132858', 'longitude' => '6.4851925'],
            ['name' => 'Huisduinen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.9531094', 'longitude' => '4.7256959'],
            ['name' => 'Huissen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9441013', 'longitude' => '5.9271487'],
            ['name' => 'Huizen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2960871', 'longitude' => '5.2801443'],
            ['name' => 'Huizinge', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3452057', 'longitude' => '6.6736326'],
            ['name' => 'Hulsberg', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.889875', 'longitude' => '5.8578124'],
            ['name' => 'Hulsel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3879936', 'longitude' => '5.1789361'],
            ['name' => 'Hulshorst', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.3624138', 'longitude' => '5.7252759'],
            ['name' => 'Hulst', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.275124', 'longitude' => '4.0697191'],
            ['name' => 'Hulten', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5722857', 'longitude' => '4.9549864'],
            ['name' => 'Hummelo', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0054488', 'longitude' => '6.2341555'],
            ['name' => 'Húns', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1673', 'longitude' => '5.66671'],
            ['name' => 'Hunsel', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1881543', 'longitude' => '5.8131944'],
            ['name' => 'Hurdegaryp', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.21487', 'longitude' => '5.941003'],
            ['name' => 'Hurwenen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8114711', 'longitude' => '5.3139749'],
            ['name' => 'Idaerd', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1187878', 'longitude' => '5.8126966'],
            ['name' => 'Idsegahuizum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0430986', 'longitude' => '5.4180548'],
            ['name' => 'Idskenhuizen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9283231', 'longitude' => '5.7137736'],
            ['name' => 'Idzega', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9799028', 'longitude' => '5.5533645'],
            ['name' => 'Iens', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1220978', 'longitude' => '5.6133302'],
            ['name' => 'IJhorst', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6593004', 'longitude' => '6.2925301'],
            ['name' => 'IJlst', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0113587', 'longitude' => '5.620591'],
            ['name' => 'IJmuiden', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4596694', 'longitude' => '4.5722245'],
            ['name' => 'IJpecolsga', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1641642', 'longitude' => '5.7817542'],
            ['name' => 'IJsbrechtum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0419773', 'longitude' => '5.6325566'],
            ['name' => 'IJsselham', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.8081866', 'longitude' => '5.9574952'],
            ['name' => 'IJsselmuiden', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5653152', 'longitude' => '5.9325723'],
            ['name' => 'IJsselstein', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0120079', 'longitude' => '5.0391572'],
            ['name' => 'IJzendijke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3217174', 'longitude' => '3.6167632'],
            ['name' => 'IJzendoorn', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9069217', 'longitude' => '5.5329587'],
            ['name' => 'Ilpendam', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4631783', 'longitude' => '4.9513713'],
            ['name' => 'Indijk', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9467921', 'longitude' => '5.6018568'],
            ['name' => 'Ingber', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8182441', 'longitude' => '5.8596677'],
            ['name' => 'Ingelum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2248968', 'longitude' => '5.7134824'],
            ['name' => 'Ingen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9601532', 'longitude' => '5.4867641'],
            ['name' => 'It Heidenskip', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9488351', 'longitude' => '5.5018875'],
            ['name' => 'Itens', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1014059', 'longitude' => '5.6432917'],
            ['name' => 'Ittervoort', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1698532', 'longitude' => '5.8180288'],
            ['name' => 'Jaarsveld', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '51.9695221', 'longitude' => '4.9774626'],
            ['name' => 'Jabeek', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9812482', 'longitude' => '5.9408642'],
            ['name' => 'Jannum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3124887', 'longitude' => '5.9027227'],
            ['name' => 'Jellum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1686191', 'longitude' => '5.7402157'],
            ['name' => 'Jelsum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2346703', 'longitude' => '5.7830762'],
            ['name' => 'Jirnsum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0806327', 'longitude' => '5.7936461'],
            ['name' => 'Jislum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3124833', 'longitude' => '5.878267'],
            ['name' => 'Jisp', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5078271', 'longitude' => '4.8483414'],
            ['name' => 'Jistrum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2120483', 'longitude' => '6.0668986'],
            ['name' => 'Jonkerslân', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.97564', 'longitude' => '6.04255'],
            ['name' => 'Jonkersvaart', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.128863', 'longitude' => '6.2998715'],
            ['name' => 'Joppe', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.208341', 'longitude' => '6.2307681'],
            ['name' => 'Jorwert', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.144848', 'longitude' => '5.7118331'],
            ['name' => 'Joure', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9628197', 'longitude' => '5.7635429'],
            ['name' => 'Jouswier', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3499847', 'longitude' => '6.073475'],
            ['name' => 'Jubbega', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0034237', 'longitude' => '6.1221374'],
            ['name' => 'Jutrijp', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.994763', 'longitude' => '5.6500956'],
            ['name' => 'Kaag', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.2160589', 'longitude' => '4.5594046'],
            ['name' => 'Kaart', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3766227', 'longitude' => '5.2703421'],
            ['name' => 'Kaatsheuvel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6514138', 'longitude' => '5.0212564'],
            ['name' => 'Kalenberg', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.7762674', 'longitude' => '5.9560481'],
            ['name' => 'Kallenkote', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.7953581', 'longitude' => '6.1722833'],
            ['name' => 'Kamerik', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1114269', 'longitude' => '4.8951413'],
            ['name' => 'Kampen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6040619', 'longitude' => '5.903176'],
            ['name' => 'Kamperland', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5706508', 'longitude' => '3.7022927'],
            ['name' => 'Kamperveen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5092678', 'longitude' => '5.9151615'],
            ['name' => 'Kantens', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3654395', 'longitude' => '6.6337947'],
            ['name' => 'Kapel-Avezaath', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8868164', 'longitude' => '5.3516459'],
            ['name' => 'Kapelle', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4847546', 'longitude' => '3.9596313'],
            ['name' => 'Kapellebrug', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2543768', 'longitude' => '4.0650501'],
            ['name' => 'Katlijk', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9473703', 'longitude' => '6.0124351'],
            ['name' => 'Kats', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5679227', 'longitude' => '3.8860162'],
            ['name' => 'Kattendijke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5233235', 'longitude' => '3.9444848'],
            ['name' => 'Katwijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1919254', 'longitude' => '4.3938879'],
            ['name' => 'Katwijk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7500836', 'longitude' => '5.8710693'],
            ['name' => 'Katwoude', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4694862', 'longitude' => '5.0471278'],
            ['name' => 'Kedichem', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.859547', 'longitude' => '5.0500158'],
            ['name' => 'Keijenborg', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0291979', 'longitude' => '6.2977603'],
            ['name' => 'Kekerdom', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8646192', 'longitude' => '6.0094122'],
            ['name' => 'Kelpen-Oler', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2180484', 'longitude' => '5.8284007'],
            ['name' => 'Kerk-Avezaath', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8915184', 'longitude' => '5.393779'],
            ['name' => 'Kerkdriel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7711528', 'longitude' => '5.3380468'],
            ['name' => 'Kerkenveld', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6674899', 'longitude' => '6.5046801'],
            ['name' => 'Kerkrade', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8919172', 'longitude' => '6.0448767'],
            ['name' => 'Kerkwerve', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.685601', 'longitude' => '3.8995116'],
            ['name' => 'Kerkwijk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7750073', 'longitude' => '5.2195059'],
            ['name' => 'Kessel', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2926693', 'longitude' => '6.0540036'],
            ['name' => 'Kesteren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.934119', 'longitude' => '5.5720304'],
            ['name' => 'Kiel-Windeweer', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1159218', 'longitude' => '6.7769511'],
            ['name' => 'Kilder', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9375549', 'longitude' => '6.2321038'],
            ['name' => 'Kimswerd', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.141862', 'longitude' => '5.4394094'],
            ['name' => 'Kinderdijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8837436', 'longitude' => '4.6330916'],
            ['name' => 'Kinnum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3753702', 'longitude' => '5.2761001'],
            ['name' => 'Klaaswaal', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.771621', 'longitude' => '4.446888'],
            ['name' => 'Klarenbeek', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1679007', 'longitude' => '6.0642918'],
            ['name' => 'Klazienaveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7325933', 'longitude' => '6.9693983'],
            ['name' => 'Klazienaveen-Noord', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7719191', 'longitude' => '7.0020222'],
            ['name' => 'Klijndijk', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8304724', 'longitude' => '6.857936'],
            ['name' => 'Klimmen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8716769', 'longitude' => '5.8846898'],
            ['name' => 'Kloetinge', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4825192', 'longitude' => '3.9192899'],
            ['name' => 'Klooster-Lidlum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2300428', 'longitude' => '5.5240626'],
            ['name' => 'Kloosterburen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3873598', 'longitude' => '6.3912951'],
            ['name' => 'Kloosterhaar', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4952797', 'longitude' => '6.6701002'],
            ['name' => 'Kloosterzande', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3693216', 'longitude' => '4.0131792'],
            ['name' => 'Klundert', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6643563', 'longitude' => '4.5328828'],
            ['name' => 'Knegsel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3996231', 'longitude' => '5.344687'],
            ['name' => 'Koarnjum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2437894', 'longitude' => '5.7807181'],
            ['name' => 'Kockengen', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1482984', 'longitude' => '4.9505617'],
            ['name' => 'Koedijk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6849868', 'longitude' => '4.7601595'],
            ['name' => 'Koekange', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7000927', 'longitude' => '6.3184641'],
            ['name' => 'Koewacht', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2293853', 'longitude' => '3.9680779'],
            ['name' => 'Kolderwolde', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.897222', 'longitude' => '5.51'],
            ['name' => 'Kolham', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1822731', 'longitude' => '6.7446024'],
            ['name' => 'Kolhorn', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7948147', 'longitude' => '4.8900181'],
            ['name' => 'Kollum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2801424', 'longitude' => '6.1477459'],
            ['name' => 'Kollumerpomp', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3040887', 'longitude' => '6.1902579'],
            ['name' => 'Kollumerzwaag', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2624507', 'longitude' => '6.0760993'],
            ['name' => 'Kommerzijl', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2957405', 'longitude' => '6.3306687'],
            ['name' => 'Koningsbosch', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0512859', 'longitude' => '5.9583775'],
            ['name' => 'Koningslust', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.3564059', 'longitude' => '5.993904'],
            ['name' => 'Koog aan de Zaan', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4607871', 'longitude' => '4.8047292'],
            ['name' => 'Kootstertille', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2118299', 'longitude' => '6.0922821'],
            ['name' => 'Kootwijk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1846413', 'longitude' => '5.7704693'],
            ['name' => 'Kootwijkerbroek', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.150776', 'longitude' => '5.6671862'],
            ['name' => 'Kornhorn', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1811895', 'longitude' => '6.2425921'],
            ['name' => 'Kornwerderzand', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0726456', 'longitude' => '5.337913'],
            ['name' => 'Kortehemmen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0837231', 'longitude' => '6.0683656'],
            ['name' => 'Kortenhoef', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2299147', 'longitude' => '5.09164'],
            ['name' => 'Kortgene', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5578335', 'longitude' => '3.8031359'],
            ['name' => 'Koudekerk aan den Rijn', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1322767', 'longitude' => '4.5983776'],
            ['name' => 'Koudekerke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4823947', 'longitude' => '3.5544021'],
            ['name' => 'Koudum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.914484', 'longitude' => '5.4482493'],
            ['name' => 'Koufurderrige', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9543965', 'longitude' => '5.6542861'],
            ['name' => 'Krabbendijke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4308295', 'longitude' => '4.1121385'],
            ['name' => 'Kraggenburg', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.662505', 'longitude' => '5.899955'],
            ['name' => 'Kreileroord', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.8414013', 'longitude' => '5.0823533'],
            ['name' => 'Krewerd', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3546854', 'longitude' => '6.8483261'],
            ['name' => 'Krimpen aan de Lek', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8967207', 'longitude' => '4.6249309'],
            ['name' => 'Krimpen aan den IJssel', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9090324', 'longitude' => '4.6073274'],
            ['name' => 'Kring van Dorth', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2205894', 'longitude' => '6.2680259'],
            ['name' => 'Krommenie', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.508514', 'longitude' => '4.7564197'],
            ['name' => 'Kronenberg', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4152483', 'longitude' => '6.0005521'],
            ['name' => 'Kropswolde', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1435452', 'longitude' => '6.7257669'],
            ['name' => 'Kruiningen', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4488556', 'longitude' => '4.034088'],
            ['name' => 'Kruisland', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5703451', 'longitude' => '4.4074783'],
            ['name' => 'Kûbaard', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1166667', 'longitude' => '5.5666667'],
            ['name' => 'Kudelstaart', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2384184', 'longitude' => '4.7519489'],
            ['name' => 'Kuinre', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.7876615', 'longitude' => '5.8412115'],
            ['name' => 'Kuitaart', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3419995', 'longitude' => '4.0344976'],
            ['name' => 'Kwadendamme', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4332889', 'longitude' => '3.8775952'],
            ['name' => 'Kwadijk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.527382', 'longitude' => '4.9837605'],
            ['name' => 'Kwintsheul', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0151806', 'longitude' => '4.2561308'],
            ['name' => 'Laag Zuthem', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4588197', 'longitude' => '6.1741547'],
            ['name' => 'Laag-Keppel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9969999', 'longitude' => '6.2240648'],
            ['name' => 'Laag-Soeren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0835588', 'longitude' => '6.0739664'],
            ['name' => 'Lage Mierde', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4059976', 'longitude' => '5.150455'],
            ['name' => 'Lage Vuursche', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1803305', 'longitude' => '5.2150904'],
            ['name' => 'Lage Zwaluwe', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7102543', 'longitude' => '4.7042699'],
            ['name' => 'Lageland', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2410519', 'longitude' => '6.6873459'],
            ['name' => 'Lambertschaag', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7482137', 'longitude' => '5.0149131'],
            ['name' => 'Lamswaarde', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3436222', 'longitude' => '4.0559661'],
            ['name' => 'Landerum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3866214', 'longitude' => '5.300388'],
            ['name' => 'Landgraaf', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9128608', 'longitude' => '6.0566905'],
            ['name' => 'Landhorst', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.618252', 'longitude' => '5.7918908'],
            ['name' => 'Landsmeer', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4295674', 'longitude' => '4.9138121'],
            ['name' => 'Langbroek', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.011957', 'longitude' => '5.3269077'],
            ['name' => 'Langedijke', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9616811', 'longitude' => '6.2816475'],
            ['name' => 'Langelille', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8423439', 'longitude' => '5.8440204'],
            ['name' => 'Langelo', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0931346', 'longitude' => '6.4449841'],
            ['name' => 'Langenboom', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7022167', 'longitude' => '5.7291508'],
            ['name' => 'Langerak', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9323151', 'longitude' => '4.8776587'],
            ['name' => 'Langeveen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4688342', 'longitude' => '6.7122981'],
            ['name' => 'Langeweg', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6409109', 'longitude' => '4.6679143'],
            ['name' => 'Langezwaag', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9824148', 'longitude' => '6.0025602'],
            ['name' => 'Langweer', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9583718', 'longitude' => '5.723091'],
            ['name' => 'Laren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1920834', 'longitude' => '6.3655408'],
            ['name' => 'Laren', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2457888', 'longitude' => '5.235175'],
            ['name' => 'Lathum', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9877312', 'longitude' => '6.0199814'],
            ['name' => 'Lattrop-Breklenkamp', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.426667', 'longitude' => '6.975833'],
            ['name' => 'Lauwersoog', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.4053662', 'longitude' => '6.2120483'],
            ['name' => 'Lauwerzijl', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3112927', 'longitude' => '6.2968599'],
            ['name' => 'Ledeacker', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6362282', 'longitude' => '5.8746627'],
            ['name' => 'Leek', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1616114', 'longitude' => '6.3906165'],
            ['name' => 'Leende', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3494735', 'longitude' => '5.5525049'],
            ['name' => 'Leens', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3592831', 'longitude' => '6.3788203'],
            ['name' => 'Leerbroek', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9085296', 'longitude' => '5.0509421'],
            ['name' => 'Leerdam', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9061425', 'longitude' => '5.0954114'],
            ['name' => 'Leermens', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3460884', 'longitude' => '6.7976523'],
            ['name' => 'Leersum', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0120583', 'longitude' => '5.4295484'],
            ['name' => 'Leeuwarden', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1660025', 'longitude' => '5.7994674'],
            ['name' => 'Legemeer', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9394865', 'longitude' => '5.7289998'],
            ['name' => 'Leiden', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1740226', 'longitude' => '4.481025'],
            ['name' => 'Leiderdorp', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1706496', 'longitude' => '4.5345305'],
            ['name' => 'Leidschendam', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0598103', 'longitude' => '4.3559008'],
            ['name' => 'Leimuiden', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.2240539', 'longitude' => '4.6668746'],
            ['name' => 'Leimuiderbrug', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2309985', 'longitude' => '4.6680189'],
            ['name' => 'Lekkerkerk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9021429', 'longitude' => '4.6904306'],
            ['name' => 'Lekkum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2256277', 'longitude' => '5.8203814'],
            ['name' => 'Lellens', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3010629', 'longitude' => '6.7086477'],
            ['name' => 'Lelystad', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.4938392', 'longitude' => '5.4383556'],
            ['name' => 'Lemele', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4541351', 'longitude' => '6.4163371'],
            ['name' => 'Lemelerveld', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4376073', 'longitude' => '6.3012715'],
            ['name' => 'Lemiers', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.7854894', 'longitude' => '5.9924527'],
            ['name' => 'Lemmer', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8568259', 'longitude' => '5.7019512'],
            ['name' => 'Lengel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8861452', 'longitude' => '6.2667255'],
            ['name' => 'Lent', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8620511', 'longitude' => '5.8671918'],
            ['name' => 'Leons', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1521734', 'longitude' => '5.6796607'],
            ['name' => 'Lepelstraat', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5495719', 'longitude' => '4.2767692'],
            ['name' => 'Lettelbert', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.189028', 'longitude' => '6.4056003'],
            ['name' => 'Lettele', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.2765024', 'longitude' => '6.2719909'],
            ['name' => 'Leunen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.508274', 'longitude' => '5.9796526'],
            ['name' => 'Leur', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8184636', 'longitude' => '5.6936586'],
            ['name' => 'Leusden', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1218579', 'longitude' => '5.4371343'],
            ['name' => 'Leuth', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8376223', 'longitude' => '5.9930785'],
            ['name' => 'Leutingewolde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1571216', 'longitude' => '6.4302357'],
            ['name' => 'Leuvenheim', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0745753', 'longitude' => '6.1393956'],
            ['name' => 'Leveroy', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2495322', 'longitude' => '5.850881'],
            ['name' => 'Lewedorp', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4951309', 'longitude' => '3.7501853'],
            ['name' => 'Lexmond', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9633397', 'longitude' => '5.0363307'],
            ['name' => 'Lichtaard', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3258678', 'longitude' => '5.9131033'],
            ['name' => 'Lichtenvoorde', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9753532', 'longitude' => '6.5639008'],
            ['name' => 'Liempde', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.569362', 'longitude' => '5.3723188'],
            ['name' => 'Lienden', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9475664', 'longitude' => '5.5183547'],
            ['name' => 'Lierderholthuis', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4357007', 'longitude' => '6.192276'],
            ['name' => 'Lieren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1622894', 'longitude' => '5.9887781'],
            ['name' => 'Lierop', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4191765', 'longitude' => '5.6821138'],
            ['name' => 'Lies', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3938612', 'longitude' => '5.3262428'],
            ['name' => 'Lieshout', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5197504', 'longitude' => '5.5945613'],
            ['name' => 'Liessel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4141759', 'longitude' => '5.821055'],
            ['name' => 'Lievelde', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0095187', 'longitude' => '6.5947685'],
            ['name' => 'Lieveren', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1152374', 'longitude' => '6.4535439'],
            ['name' => 'Lijnden', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3538766', 'longitude' => '4.7544953'],
            ['name' => 'Limbricht', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0127729', 'longitude' => '5.8369369'],
            ['name' => 'Limmen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5715831', 'longitude' => '4.6942467'],
            ['name' => 'Linde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6394212', 'longitude' => '6.4477951'],
            ['name' => 'Linden', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7492987', 'longitude' => '5.8333084'],
            ['name' => 'Linne', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.155428', 'longitude' => '5.9405902'],
            ['name' => 'Linschoten', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0613274', 'longitude' => '4.9149988'],
            ['name' => 'Lioessens', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3805168', 'longitude' => '6.0890796'],
            ['name' => 'Lippenhuizen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0174444', 'longitude' => '6.0919597'],
            ['name' => 'Lisse', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.2666055', 'longitude' => '4.5650765'],
            ['name' => 'Lisserbroek', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2605498', 'longitude' => '4.5709544'],
            ['name' => 'Lith', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.8065563', 'longitude' => '5.4399971'],
            ['name' => 'Lithoijen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.8009283', 'longitude' => '5.4591853'],
            ['name' => 'Lobith', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.861895', 'longitude' => '6.1185933'],
            ['name' => 'Lochem', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1583796', 'longitude' => '6.4054172'],
            ['name' => 'Loenen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1164315', 'longitude' => '6.0190086'],
            ['name' => 'Loenen aan de Vecht', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.2110379', 'longitude' => '5.0231899'],
            ['name' => 'Loenersloot', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.2294321', 'longitude' => '4.9993569'],
            ['name' => 'Loënga', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.05', 'longitude' => '5.6833333'],
            ['name' => 'Loerbeek', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9202429', 'longitude' => '6.1989397'],
            ['name' => 'Lollum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1258912', 'longitude' => '5.5309636'],
            ['name' => 'Lomm', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4482863', 'longitude' => '6.1696691'],
            ['name' => 'Longerhouw', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0692241', 'longitude' => '5.4784098'],
            ['name' => 'Loo', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.930351', 'longitude' => '5.9871029'],
            ['name' => 'Loon', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0128714', 'longitude' => '6.6119947'],
            ['name' => 'Loon op Zand', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6270137', 'longitude' => '5.0720086'],
            ['name' => 'Loosbroek', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6735138', 'longitude' => '5.500741'],
            ['name' => 'Loosdrecht', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.216667', 'longitude' => '5.066667'],
            ['name' => 'Loozen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5936784', 'longitude' => '6.6654677'],
            ['name' => 'Lopik', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '51.974861', 'longitude' => '4.9451478'],
            ['name' => 'Lopikerkapel', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '51.9919862', 'longitude' => '5.0458469'],
            ['name' => 'Loppersum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3321749', 'longitude' => '6.7479874'],
            ['name' => 'Losdorp', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3753644', 'longitude' => '6.8355789'],
            ['name' => 'Losser', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.2560984', 'longitude' => '6.9854056'],
            ['name' => 'Lottum', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4608598', 'longitude' => '6.1605462'],
            ['name' => 'Lucaswolde', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1836312', 'longitude' => '6.3002186'],
            ['name' => 'Luchthaven Schiphol', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3105386', 'longitude' => '4.7682744'],
            ['name' => 'Luddeweer', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.252436', 'longitude' => '6.7402444'],
            ['name' => 'Luinjeberd', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9918842', 'longitude' => '5.9247596'],
            ['name' => 'Lunteren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0882573', 'longitude' => '5.6173006'],
            ['name' => 'Lutjebroek', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6983506', 'longitude' => '5.2057581'],
            ['name' => 'Lutjegast', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.234684', 'longitude' => '6.2574597'],
            ['name' => 'Lutjewinkel', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7675819', 'longitude' => '4.885082'],
            ['name' => 'Lutkewierum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0886961', 'longitude' => '5.663273'],
            ['name' => 'Luttelgeest', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.7452418', 'longitude' => '5.8533301'],
            ['name' => 'Lutten', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6111248', 'longitude' => '6.5735742'],
            ['name' => 'Luttenberg', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4048721', 'longitude' => '6.3675484'],
            ['name' => 'Luxwoude', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9964646', 'longitude' => '5.9822194'],
            ['name' => 'Luyksgestel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.2893698', 'longitude' => '5.3258872'],
            ['name' => 'Maarheeze', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3103841', 'longitude' => '5.6148653'],
            ['name' => 'Maarn', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0655445', 'longitude' => '5.3768954'],
            ['name' => 'Maarsbergen', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0581194', 'longitude' => '5.4054317'],
            ['name' => 'Maarssen', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1225934', 'longitude' => '5.0312314'],
            ['name' => 'Maartensdijk', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1594706', 'longitude' => '5.1670032'],
            ['name' => 'Maasbommel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8216389', 'longitude' => '5.534452'],
            ['name' => 'Maasbracht', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1404101', 'longitude' => '5.888583'],
            ['name' => 'Maasbree', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.3584896', 'longitude' => '6.0503002'],
            ['name' => 'Maasdam', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7876295', 'longitude' => '4.5566676'],
            ['name' => 'Maasdijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9593107', 'longitude' => '4.2144274'],
            ['name' => 'Maashees', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5701118', 'longitude' => '6.03481'],
            ['name' => 'Maasland', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9350968', 'longitude' => '4.2728618'],
            ['name' => 'Maassluis', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9360096', 'longitude' => '4.2418192'],
            ['name' => 'Maastricht', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8234882', 'longitude' => '5.706143'],
            ['name' => 'Maastricht-Airport', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.924444', 'longitude' => '5.781111'],
            ['name' => 'Maasvlakte', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.962398', 'longitude' => '4.0567997'],
            ['name' => 'Macharen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.8043581', 'longitude' => '5.5453565'],
            ['name' => 'Made', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6807586', 'longitude' => '4.7943492'],
            ['name' => 'Makkinga', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.980487', 'longitude' => '6.2173244'],
            ['name' => 'Makkum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0561114', 'longitude' => '5.4032128'],
            ['name' => 'Malden', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7832872', 'longitude' => '5.8533248'],
            ['name' => 'Mander', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4451854', 'longitude' => '6.8260297'],
            ['name' => 'Manderveen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4453261', 'longitude' => '6.7781231'],
            ['name' => 'Mantgum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1291256', 'longitude' => '5.7206493'],
            ['name' => 'Mantinge', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8033399', 'longitude' => '6.613972'],
            ['name' => 'Maren-Kessel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7957011', 'longitude' => '5.3946991'],
            ['name' => 'Margraten', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8204632', 'longitude' => '5.8209934'],
            ['name' => 'Maria Hoop', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.091389', 'longitude' => '5.969444'],
            ['name' => 'Mariahout', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5397618', 'longitude' => '5.5714891'],
            ['name' => 'Mariaparochie', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3802348', 'longitude' => '6.7069399'],
            ['name' => 'Mariënberg', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5166667', 'longitude' => '6.5666667'],
            ['name' => 'Mariënheem', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3833333', 'longitude' => '6.3166667'],
            ['name' => 'Mariënvelde', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0166667', 'longitude' => '6.4666667'],
            ['name' => 'Marijenkampen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.8154534', 'longitude' => '6.0589933'],
            ['name' => 'Markelo', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.2318971', 'longitude' => '6.5000676'],
            ['name' => 'Marken', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4589926', 'longitude' => '5.1032057'],
            ['name' => 'Markenbinnen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5302023', 'longitude' => '4.7812856'],
            ['name' => 'Marknesse', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.7115592', 'longitude' => '5.8645588'],
            ['name' => 'Marle', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4132581', 'longitude' => '6.1260936'],
            ['name' => 'Marrum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.322673', 'longitude' => '5.8018778'],
            ['name' => 'Marsum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2107798', 'longitude' => '5.7266674'],
            ['name' => 'Marum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1462522', 'longitude' => '6.2673259'],
            ['name' => 'Marwijksoord', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9630792', 'longitude' => '6.6596679'],
            ['name' => 'Mastenbroek', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5760505', 'longitude' => '6.0335428'],
            ['name' => 'Matsloot', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.2', 'longitude' => '6.466667'],
            ['name' => 'Maurik', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9617905', 'longitude' => '5.421033'],
            ['name' => 'Mechelen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.7953616', 'longitude' => '5.9247456'],
            ['name' => 'Medemblik', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7674467', 'longitude' => '5.1069179'],
            ['name' => 'Meeden', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1387725', 'longitude' => '6.9284995'],
            ['name' => 'Meedhuizen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.287555', 'longitude' => '6.9113476'],
            ['name' => 'Meerkerk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9184658', 'longitude' => '4.9899362'],
            ['name' => 'Meerlo', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.5135768', 'longitude' => '6.0854637'],
            ['name' => 'Meerssen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8849427', 'longitude' => '5.7526367'],
            ['name' => 'Meeuwen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.728317', 'longitude' => '5.0090627'],
            ['name' => 'Megchelen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8386731', 'longitude' => '6.3935931'],
            ['name' => 'Megen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.8213739', 'longitude' => '5.5636481'],
            ['name' => 'Meijel', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.3440883', 'longitude' => '5.8908029'],
            ['name' => 'Melderslo', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4615797', 'longitude' => '6.084853'],
            ['name' => 'Melick', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1572306', 'longitude' => '6.033625'],
            ['name' => 'Meliskerke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5140606', 'longitude' => '3.5097681'],
            ['name' => 'Melissant', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7700572', 'longitude' => '4.0707187'],
            ['name' => 'Menaam', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2179186', 'longitude' => '5.6618266'],
            ['name' => 'Mensingeweer', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3516434', 'longitude' => '6.4648158'],
            ['name' => 'Meppel', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6839281', 'longitude' => '6.1772942'],
            ['name' => 'Meppen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7822588', 'longitude' => '6.6948796'],
            ['name' => 'Merkelbeek', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9539439', 'longitude' => '5.9400246'],
            ['name' => 'Merselo', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.5297637', 'longitude' => '5.9283115'],
            ['name' => 'Meteren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.863947', 'longitude' => '5.2813551'],
            ['name' => 'Meterik', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4552708', 'longitude' => '6.0249317'],
            ['name' => 'Metslawier', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3606625', 'longitude' => '6.0665857'],
            ['name' => 'Mheer', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.7785433', 'longitude' => '5.7927004'],
            ['name' => 'Middelaar', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.7247379', 'longitude' => '5.9156076'],
            ['name' => 'Middelburg', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4979322', 'longitude' => '3.644966'],
            ['name' => 'Middelharnis', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7532936', 'longitude' => '4.1646715'],
            ['name' => 'Middelie', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5355665', 'longitude' => '5.0158893'],
            ['name' => 'Middelstum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3470805', 'longitude' => '6.6416276'],
            ['name' => 'Middenbeemster', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5481066', 'longitude' => '4.9109338'],
            ['name' => 'Middenmeer', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.8110945', 'longitude' => '4.9948975'],
            ['name' => 'Midlaren', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1096514', 'longitude' => '6.6778555'],
            ['name' => 'Midlum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1881629', 'longitude' => '5.4445904'],
            ['name' => 'Midsland', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.382631', 'longitude' => '5.2874422'],
            ['name' => 'Midwolda', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.201251', 'longitude' => '7.0027091'],
            ['name' => 'Midwolde', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1804874', 'longitude' => '6.392191'],
            ['name' => 'Midwoud', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.712653', 'longitude' => '5.0703139'],
            ['name' => 'Miedum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2354527', 'longitude' => '5.8388712'],
            ['name' => 'Mierlo', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4389663', 'longitude' => '5.6200096'],
            ['name' => 'Mijdrecht', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.2168475', 'longitude' => '4.8449787'],
            ['name' => 'Mijnsheerenland', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7968546', 'longitude' => '4.4852016'],
            ['name' => 'Mildam', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9349101', 'longitude' => '6.0030051'],
            ['name' => 'Milheeze', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5038039', 'longitude' => '5.7800695'],
            ['name' => 'Mill', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6877193', 'longitude' => '5.7845872'],
            ['name' => 'Millingen aan de Rijn', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8633', 'longitude' => '6.0475'],
            ['name' => 'Milsbeek', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.7265999', 'longitude' => '5.9507431'],
            ['name' => 'Minnertsga', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2509346', 'longitude' => '5.5980342'],
            ['name' => 'Mirns', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8567456', 'longitude' => '5.4649598'],
            ['name' => 'Moddergat', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.4030752', 'longitude' => '6.0819604'],
            ['name' => 'Moerdijk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6881524', 'longitude' => '4.6079777'],
            ['name' => 'Moergestel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5462872', 'longitude' => '5.1709311'],
            ['name' => 'Moerkapelle', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0402845', 'longitude' => '4.5736313'],
            ['name' => 'Moerstraten', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5410276', 'longitude' => '4.3420642'],
            ['name' => 'Molenaarsgraaf', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8776962', 'longitude' => '4.8287892'],
            ['name' => 'Molenhoek', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.7650181', 'longitude' => '5.8699691'],
            ['name' => 'Molenschot', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5728921', 'longitude' => '4.8820195'],
            ['name' => 'Molkwerum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9003905', 'longitude' => '5.39941'],
            ['name' => 'Monnickendam', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4555687', 'longitude' => '5.0392316'],
            ['name' => 'Monster', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0239545', 'longitude' => '4.1731144'],
            ['name' => 'Montfoort', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0362127', 'longitude' => '4.9518586'],
            ['name' => 'Montfort', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1260454', 'longitude' => '5.9476358'],
            ['name' => 'Mook', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.7514159', 'longitude' => '5.8834801'],
            ['name' => 'Mookhoek', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7520703', 'longitude' => '4.5957148'],
            ['name' => 'Moordrecht', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9873863', 'longitude' => '4.6689582'],
            ['name' => 'Moorveld', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9192879', 'longitude' => '5.764185'],
            ['name' => 'Morra', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3719241', 'longitude' => '6.0879929'],
            ['name' => 'Mortel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5389606', 'longitude' => '5.7197279'],
            ['name' => 'Muiden', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3286972', 'longitude' => '5.0683449'],
            ['name' => 'Muiderberg', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3263049', 'longitude' => '5.1165375'],
            ['name' => 'Mûnein', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.25164', 'longitude' => '5.91874'],
            ['name' => 'Munnekeburen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8508842', 'longitude' => '5.8880353'],
            ['name' => 'Munnekezijl', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3039412', 'longitude' => '6.2715022'],
            ['name' => 'Munstergeleen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9741745', 'longitude' => '5.8639537'],
            ['name' => 'Muntendam', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1350842', 'longitude' => '6.8689358'],
            ['name' => 'Mussel', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '52.9567772', 'longitude' => '7.0387702'],
            ['name' => 'Musselkanaal', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '52.9268737', 'longitude' => '7.0180003'],
            ['name' => 'Naaldwijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0010123', 'longitude' => '4.2031587'],
            ['name' => 'Naarden', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.287546', 'longitude' => '5.1261305'],
            ['name' => 'Nagele', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.6441699', 'longitude' => '5.7242342'],
            ['name' => 'Nederasselt', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7721853', 'longitude' => '5.7434596'],
            ['name' => 'Nederhemert', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.762778', 'longitude' => '5.161667'],
            ['name' => 'Nederhorst den Berg', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2601767', 'longitude' => '5.0449932'],
            ['name' => 'Nederland', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.7549781', 'longitude' => '5.9652516'],
            ['name' => 'Nederweert', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2865631', 'longitude' => '5.7527014'],
            ['name' => 'Nederweert-Eind', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.276111', 'longitude' => '5.779722'],
            ['name' => 'Neede', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.133808', 'longitude' => '6.6293318'],
            ['name' => 'Neer', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.259826', 'longitude' => '5.9893002'],
            ['name' => 'Neerijnen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8319019', 'longitude' => '5.2793557'],
            ['name' => 'Neeritter', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1645144', 'longitude' => '5.8030819'],
            ['name' => 'Neerkant', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3684598', 'longitude' => '5.8667024'],
            ['name' => 'Nes', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.4463849', 'longitude' => '5.7761027'],
            ['name' => 'Netersel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4045925', 'longitude' => '5.2096153'],
            ['name' => 'Netterden', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8560488', 'longitude' => '6.3138811'],
            ['name' => 'Niawier', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3636696', 'longitude' => '6.0477812'],
            ['name' => 'Nibbixwoud', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6929271', 'longitude' => '5.0567118'],
            ['name' => 'Niebert', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.157657', 'longitude' => '6.3206015'],
            ['name' => 'Niehove', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2899865', 'longitude' => '6.3666981'],
            ['name' => 'Niekerk', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.341901', 'longitude' => '6.3291415'],
            ['name' => 'Nietap', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1587848', 'longitude' => '6.4008223'],
            ['name' => 'Nieuw Balinge', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7673402', 'longitude' => '6.6056588'],
            ['name' => 'Nieuw en Sint Joosland', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4834686', 'longitude' => '3.6583794'],
            ['name' => 'Nieuw Heeten', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3194906', 'longitude' => '6.3515673'],
            ['name' => 'Nieuw Vennep', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2537068', 'longitude' => '4.6567455'],
            ['name' => 'Nieuw-Amsterdam', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7145064', 'longitude' => '6.863239'],
            ['name' => 'Nieuw-Annerveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0660183', 'longitude' => '6.7759541'],
            ['name' => 'Nieuw-Beerta', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1892256', 'longitude' => '7.1625112'],
            ['name' => 'Nieuw-Beijerland', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8116663', 'longitude' => '4.3417332'],
            ['name' => 'Nieuw-Buinen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9546087', 'longitude' => '6.9293619'],
            ['name' => 'Nieuw-Dordrecht', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7485136', 'longitude' => '6.9678617'],
            ['name' => 'Nieuw-Lekkerland', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8872759', 'longitude' => '4.6858964'],
            ['name' => 'Nieuw-Namen', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2937002', 'longitude' => '4.1613557'],
            ['name' => 'Nieuw-Roden', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1282095', 'longitude' => '6.3793879'],
            ['name' => 'Nieuw-Scheemda', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.209444', 'longitude' => '6.942778'],
            ['name' => 'Nieuw-Schoonebeek', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.646371', 'longitude' => '6.9859122'],
            ['name' => 'Nieuw-Vossemeer', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5896321', 'longitude' => '4.2179697'],
            ['name' => 'Nieuw-Weerdinge', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8567203', 'longitude' => '6.9875144'],
            ['name' => 'Nieuwaal', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8098893', 'longitude' => '5.1790214'],
            ['name' => 'Nieuwdorp', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4705122', 'longitude' => '3.7403466'],
            ['name' => 'Nieuwe Niedorp', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7377535', 'longitude' => '4.8913015'],
            ['name' => 'Nieuwe Pekela', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.0646944', 'longitude' => '6.9462204'],
            ['name' => 'Nieuwe Wetering', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.204891', 'longitude' => '4.6158037'],
            ['name' => 'Nieuwe-Tonge', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7137696', 'longitude' => '4.1648577'],
            ['name' => 'Nieuwebrug', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9907088', 'longitude' => '5.8849227'],
            ['name' => 'Nieuwediep', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0400171', 'longitude' => '6.8605341'],
            ['name' => 'Nieuwegein', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0330418', 'longitude' => '5.1055921'],
            ['name' => 'Nieuwehorne', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9483417', 'longitude' => '6.0570387'],
            ['name' => 'Nieuwendijk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7704114', 'longitude' => '4.9219419'],
            ['name' => 'Nieuwer-Ter-Aa', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1908875', 'longitude' => '4.9819382'],
            ['name' => 'Nieuwerbrug', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0778881', 'longitude' => '4.8127843'],
            ['name' => 'Nieuwerkerk', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.6496411', 'longitude' => '4.0004632'],
            ['name' => 'Nieuwerkerk aan den IJssel', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9761227', 'longitude' => '4.6201103'],
            ['name' => 'Nieuweroord', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7302483', 'longitude' => '6.5639159'],
            ['name' => 'Nieuwersluis', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.196389', 'longitude' => '5.007222'],
            ['name' => 'Nieuweschoot', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9309449', 'longitude' => '5.9332436'],
            ['name' => 'Nieuwkoop', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1500559', 'longitude' => '4.777359'],
            ['name' => 'Nieuwkuijk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6903595', 'longitude' => '5.1780672'],
            ['name' => 'Nieuwland', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9011115', 'longitude' => '5.0150939'],
            ['name' => 'Nieuwlande', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6951862', 'longitude' => '6.6101208'],
            ['name' => 'Nieuwlande Coevorden', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7044659', 'longitude' => '6.6408586'],
            ['name' => 'Nieuwleusen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5845594', 'longitude' => '6.2855194'],
            ['name' => 'Nieuwolda', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2448575', 'longitude' => '6.9745486'],
            ['name' => 'Nieuwpoort', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9347419', 'longitude' => '4.8692024'],
            ['name' => 'Nieuwstadt', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0368359', 'longitude' => '5.8618076'],
            ['name' => 'Nieuwveen', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1982849', 'longitude' => '4.7566311'],
            ['name' => 'Nieuwvliet', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3719096', 'longitude' => '3.4733429'],
            ['name' => 'Niezijl', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.264168', 'longitude' => '6.339157'],
            ['name' => 'Niftrik', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7964381', 'longitude' => '5.6712102'],
            ['name' => 'Nigtevecht', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.2738533', 'longitude' => '5.0285536'],
            ['name' => 'Nij Beets', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0702908', 'longitude' => '6.0032155'],
            ['name' => 'Nijbroek', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2917672', 'longitude' => '6.0617326'],
            ['name' => 'Nijeberkoop', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9586587', 'longitude' => '6.191014'],
            ['name' => 'Nijega', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1406092', 'longitude' => '6.0262654'],
            ['name' => 'Nijehaske', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9613501', 'longitude' => '5.8935762'],
            ['name' => 'Nijeholtpade', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9124446', 'longitude' => '6.0783552'],
            ['name' => 'Nijeholtwolde', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8959354', 'longitude' => '5.9871194'],
            ['name' => 'Nijelamer', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8862115', 'longitude' => '5.9582476'],
            ['name' => 'Nijemirdum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8557002', 'longitude' => '5.5673222'],
            ['name' => 'Nijensleek', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.833003', 'longitude' => '6.1601381'],
            ['name' => 'Nijetrijne', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8429864', 'longitude' => '5.9086643'],
            ['name' => 'Nijeveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7316875', 'longitude' => '6.1636226'],
            ['name' => 'Nijhuizum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9801037', 'longitude' => '5.485533'],
            ['name' => 'Nijkerk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2165076', 'longitude' => '5.4624407'],
            ['name' => 'Nijkerkerveen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.195124', 'longitude' => '5.4665941'],
            ['name' => 'Nijland', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0509933', 'longitude' => '5.5765426'],
            ['name' => 'Nijlande', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9739045', 'longitude' => '6.6267244'],
            ['name' => 'Nijmegen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8320715', 'longitude' => '5.7804025'],
            ['name' => 'Nijverdal', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3810725', 'longitude' => '6.4812109'],
            ['name' => 'Nispen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4864749', 'longitude' => '4.4532481'],
            ['name' => 'Nisse', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4557231', 'longitude' => '3.8518473'],
            ['name' => 'Nistelrode', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7043949', 'longitude' => '5.5612692'],
            ['name' => 'Noardburgum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2252228', 'longitude' => '6.0034093'],
            ['name' => 'Nooitgedacht', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9680301', 'longitude' => '6.6648143'],
            ['name' => 'Noorbeek', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.768969', 'longitude' => '5.8126918'],
            ['name' => 'Noord-Scharwoude', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6986574', 'longitude' => '4.8108679'],
            ['name' => 'Noord-Sleen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7918785', 'longitude' => '6.8022555'],
            ['name' => 'Noordbeemster', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5797174', 'longitude' => '4.9322059'],
            ['name' => 'Noordbroek', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1982756', 'longitude' => '6.8729858'],
            ['name' => 'Noordeinde', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.5136741', 'longitude' => '5.8746885'],
            ['name' => 'Noordeinde', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5713907', 'longitude' => '4.8356906'],
            ['name' => 'Noordeloos', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9041025', 'longitude' => '4.944463'],
            ['name' => 'Noorden', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1725145', 'longitude' => '4.8553571'],
            ['name' => 'Noordgouwe', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.6934407', 'longitude' => '3.9382807'],
            ['name' => 'Noordhoek', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6429953', 'longitude' => '4.5336613'],
            ['name' => 'Noordhorn', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2608598', 'longitude' => '6.3953353'],
            ['name' => 'Noordlaren', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1209975', 'longitude' => '6.6655157'],
            ['name' => 'Noordscheschut', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7237546', 'longitude' => '6.5356'],
            ['name' => 'Noordwelle', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.7180023', 'longitude' => '3.7923999'],
            ['name' => 'Noordwijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.3076858', 'longitude' => '4.5010698'],
            ['name' => 'Noordwijk', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1702202', 'longitude' => '6.2572103'],
            ['name' => 'Noordwijkerhout', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.2601939', 'longitude' => '4.4955838'],
            ['name' => 'Noordwolde', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8905767', 'longitude' => '6.1412468'],
            ['name' => 'Noordwolde', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2723056', 'longitude' => '6.588888'],
            ['name' => 'Nootdorp', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0479345', 'longitude' => '4.3898329'],
            ['name' => 'Norg', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0654251', 'longitude' => '6.4615554'],
            ['name' => 'Notter', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.333679', 'longitude' => '6.5193307'],
            ['name' => 'Nuenen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4942205', 'longitude' => '5.5535147'],
            ['name' => 'Nuis', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1513902', 'longitude' => '6.3023941'],
            ['name' => 'Nuland', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7301383', 'longitude' => '5.419946'],
            ['name' => 'Numansdorp', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.734768', 'longitude' => '4.4382137'],
            ['name' => 'Nunhem', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2453624', 'longitude' => '5.9609248'],
            ['name' => 'Nunspeet', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.373101', 'longitude' => '5.8134001'],
            ['name' => 'Nuth', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9114274', 'longitude' => '5.8925961'],
            ['name' => 'Nutter', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4229625', 'longitude' => '6.8807226'],
            ['name' => 'Obbicht', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0280231', 'longitude' => '5.7812383'],
            ['name' => 'Obdam', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6760192', 'longitude' => '4.9081883'],
            ['name' => 'Ochten', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9086097', 'longitude' => '5.5666792'],
            ['name' => 'Odijk', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0521446', 'longitude' => '5.2356248'],
            ['name' => 'Odiliapeel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6439997', 'longitude' => '5.7029224'],
            ['name' => 'Odoorn', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8505215', 'longitude' => '6.8470359'],
            ['name' => 'Odoornerveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.843806', 'longitude' => '6.7865982'],
            ['name' => 'Oeffelt', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6928062', 'longitude' => '5.9386646'],
            ['name' => 'Oegstgeest', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1940338', 'longitude' => '4.4793487'],
            ['name' => 'Oene', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.3441039', 'longitude' => '6.0473687'],
            ['name' => 'Oentsjerk', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2533813', 'longitude' => '5.8987505'],
            ['name' => 'Offingawier', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.030926', 'longitude' => '5.6941529'],
            ['name' => 'Ohé en Laak', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1166667', 'longitude' => '5.85'],
            ['name' => 'Oijen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.825144', 'longitude' => '5.5027547'],
            ['name' => 'Oirlo', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.5148307', 'longitude' => '6.0331578'],
            ['name' => 'Oirsbeek', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9501105', 'longitude' => '5.9079467'],
            ['name' => 'Oirschot', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4981522', 'longitude' => '5.31227'],
            ['name' => 'Oisterwijk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.584334', 'longitude' => '5.1683116'],
            ['name' => 'Okkenbroek', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.2983662', 'longitude' => '6.320483'],
            ['name' => 'Olburgen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0456583', 'longitude' => '6.123997'],
            ['name' => 'Oldeberkoop', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9386406', 'longitude' => '6.1307136'],
            ['name' => 'Oldebroek', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.4474448', 'longitude' => '5.8983168'],
            ['name' => 'Oldeholtpade', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8927613', 'longitude' => '6.047896'],
            ['name' => 'Oldeholtwolde', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9064184', 'longitude' => '6.0107631'],
            ['name' => 'Oldehove', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3037688', 'longitude' => '6.3962634'],
            ['name' => 'Oldekerk', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2192619', 'longitude' => '6.3393857'],
            ['name' => 'Oldelamer', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8712795', 'longitude' => '5.9320965'],
            ['name' => 'Oldemarkt', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.8201219', 'longitude' => '5.9748349'],
            ['name' => 'Oldenzaal', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3248619', 'longitude' => '6.9064694'],
            ['name' => 'Oldenzijl', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3937428', 'longitude' => '6.7163208'],
            ['name' => 'Oldeouwer', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9181233', 'longitude' => '5.7982042'],
            ['name' => 'Oldetrijne', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8619047', 'longitude' => '5.946056'],
            ['name' => 'Olst', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3377894', 'longitude' => '6.1141253'],
            ['name' => 'Olterterp', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0665481', 'longitude' => '6.1006335'],
            ['name' => 'Ommel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4231409', 'longitude' => '5.7476111'],
            ['name' => 'Ommen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5248059', 'longitude' => '6.4262926'],
            ['name' => 'Ommeren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.94795', 'longitude' => '5.493864'],
            ['name' => 'Onderdendam', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.334958', 'longitude' => '6.5888657'],
            ['name' => 'Onna', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.7731967', 'longitude' => '6.1598236'],
            ['name' => 'Onnen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1547795', 'longitude' => '6.6434991'],
            ['name' => 'Onstwedde', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.0329259', 'longitude' => '7.0404253'],
            ['name' => 'Ooij', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8546481', 'longitude' => '5.9391535'],
            ['name' => 'Ooltgensplaat', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.682876', 'longitude' => '4.330104'],
            ['name' => 'Oost- West- en Middelbeers', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.471631', 'longitude' => '5.2430774'],
            ['name' => 'Oost-Graftdijk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5451072', 'longitude' => '4.8138621'],
            ['name' => 'Oost-Souburg', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.467957', 'longitude' => '3.6055656'],
            ['name' => 'Oostburg', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3269782', 'longitude' => '3.4896439'],
            ['name' => 'Oostdijk', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4435618', 'longitude' => '4.0789366'],
            ['name' => 'Oosteind', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6460883', 'longitude' => '4.9036273'],
            ['name' => 'Oosterbeek', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9802492', 'longitude' => '5.8413961'],
            ['name' => 'Oosterbierum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2345932', 'longitude' => '5.5123207'],
            ['name' => 'Oosterblokker', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6686263', 'longitude' => '5.1179221'],
            ['name' => 'Oosterend', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '53.0853623', 'longitude' => '4.8768743'],
            ['name' => 'Oosterend', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.4043348', 'longitude' => '5.379603'],
            ['name' => 'Oosterhesselen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.757589', 'longitude' => '6.7173263'],
            ['name' => 'Oosterhout', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9511714', 'longitude' => '5.8622528'],
            ['name' => 'Oosterhout', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6700535', 'longitude' => '4.8605876'],
            ['name' => 'Oosterland', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.6501195', 'longitude' => '4.0375444'],
            ['name' => 'Oosterleek', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6389783', 'longitude' => '5.1971095'],
            ['name' => 'Oosternieland', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.4012414', 'longitude' => '6.7552403'],
            ['name' => 'Oosternijkerk', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3791579', 'longitude' => '6.0535304'],
            ['name' => 'Oosterstreek', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.899167', 'longitude' => '6.169167'],
            ['name' => 'Oosterwijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.878744', 'longitude' => '5.0786707'],
            ['name' => 'Oosterwijtwerd', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3375213', 'longitude' => '6.8146678'],
            ['name' => 'Oosterwolde', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.4650841', 'longitude' => '5.89463'],
            ['name' => 'Oosterwolde', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9982454', 'longitude' => '6.2866004'],
            ['name' => 'Oosterzee', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8699773', 'longitude' => '5.7529451'],
            ['name' => 'Oosthem', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0165259', 'longitude' => '5.6012921'],
            ['name' => 'Oosthuizen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5739553', 'longitude' => '4.9975843'],
            ['name' => 'Oostkapelle', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.567147', 'longitude' => '3.5525823'],
            ['name' => 'Oostknollendam', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5166916', 'longitude' => '4.7906888'],
            ['name' => 'Oostrum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3316767', 'longitude' => '6.0616104'],
            ['name' => 'Oostrum', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.528588', 'longitude' => '6.0161961'],
            ['name' => 'Oostvoorne', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9113563', 'longitude' => '4.0946488'],
            ['name' => 'Oostwold', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2019143', 'longitude' => '6.4399362'],
            ['name' => 'Oostwoud', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7252238', 'longitude' => '5.0905909'],
            ['name' => 'Oostzaan', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4404972', 'longitude' => '4.8757219'],
            ['name' => 'Ootmarsum', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4076329', 'longitude' => '6.897314'],
            ['name' => 'Opeinde', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1347884', 'longitude' => '6.0555258'],
            ['name' => 'Opende', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1743619', 'longitude' => '6.1983669'],
            ['name' => 'Ophemert', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8448045', 'longitude' => '5.3870453'],
            ['name' => 'Opheusden', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9330254', 'longitude' => '5.629707'],
            ['name' => 'Opijnen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.826866', 'longitude' => '5.2979789'],
            ['name' => 'Oploo', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6083434', 'longitude' => '5.8751423'],
            ['name' => 'Opmeer', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7053787', 'longitude' => '4.9426672'],
            ['name' => 'Oppenhuizen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0125795', 'longitude' => '5.6964222'],
            ['name' => 'Opperdoes', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7602994', 'longitude' => '5.0765027'],
            ['name' => 'Oranje', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9072505', 'longitude' => '6.4451127'],
            ['name' => 'Oranjewoud', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9504028', 'longitude' => '5.9633787'],
            ['name' => 'Orvelte', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8438688', 'longitude' => '6.6598629'],
            ['name' => 'Ospel', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2995048', 'longitude' => '5.7861993'],
            ['name' => 'Oss', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7610501', 'longitude' => '5.5510411'],
            ['name' => 'Ossendrecht', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3946825', 'longitude' => '4.3335782'],
            ['name' => 'Ossenisse', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3884661', 'longitude' => '3.9804612'],
            ['name' => 'Ossenwaard', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '51.991944', 'longitude' => '5.137222'],
            ['name' => 'Ossenzijl', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.8087816', 'longitude' => '5.9211295'],
            ['name' => 'Oterleek', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6368592', 'longitude' => '4.8348999'],
            ['name' => 'Otterlo', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0996367', 'longitude' => '5.773453'],
            ['name' => 'Ottersum', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.7024505', 'longitude' => '5.9845826'],
            ['name' => 'Ottoland', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8908145', 'longitude' => '4.8615678'],
            ['name' => 'Oud Gastel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5839216', 'longitude' => '4.4629309'],
            ['name' => 'Oud-Ade', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1916423', 'longitude' => '4.5664685'],
            ['name' => 'Oud-Alblas', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8569169', 'longitude' => '4.7034111'],
            ['name' => 'Oud-Annerveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.088611', 'longitude' => '6.760556'],
            ['name' => 'Oud-Beijerland', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8245814', 'longitude' => '4.3926088'],
            ['name' => 'Oud-Ootmarsum', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4180102', 'longitude' => '6.9089293'],
            ['name' => 'Oud-Vossemeer', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5705615', 'longitude' => '4.198129'],
            ['name' => 'Oud-Zuilen', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1280085', 'longitude' => '5.0703357'],
            ['name' => 'Ouddorp', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8090723', 'longitude' => '3.9352037'],
            ['name' => 'Oude Bildtzijl', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3136219', 'longitude' => '5.708998'],
            ['name' => 'Oude Meer', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2899333', 'longitude' => '4.7833671'],
            ['name' => 'Oude Pekela', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1032425', 'longitude' => '7.0064744'],
            ['name' => 'Oude Wetering', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.214167', 'longitude' => '4.644444'],
            ['name' => 'Oude Willem', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9068106', 'longitude' => '6.3291884'],
            ['name' => 'Oude-Niedorp', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.718574', 'longitude' => '4.8760966'],
            ['name' => 'Oude-Tonge', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.6909767', 'longitude' => '4.2126832'],
            ['name' => 'Oudega', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1255486', 'longitude' => '5.9969873'],
            ['name' => 'Oudehaske', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9568858', 'longitude' => '5.8714262'],
            ['name' => 'Oudehorne', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9609287', 'longitude' => '6.0765496'],
            ['name' => 'Oudelande', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.411102', 'longitude' => '3.8528273'],
            ['name' => 'Oudemirdum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8494203', 'longitude' => '5.5332441'],
            ['name' => 'Oudemolen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0494384', 'longitude' => '6.6390053'],
            ['name' => 'Oudemolen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6648557', 'longitude' => '4.4590927'],
            ['name' => 'Oudenbosch', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5832716', 'longitude' => '4.5275943'],
            ['name' => 'Oudendijk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6010281', 'longitude' => '4.966909'],
            ['name' => 'Oudenhoorn', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8272731', 'longitude' => '4.1915346'],
            ['name' => 'Ouderkerk aan de Amstel', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2947295', 'longitude' => '4.915337'],
            ['name' => 'Ouderkerk aan den IJssel', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9324481', 'longitude' => '4.6371786'],
            ['name' => 'Oudeschans', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1384698', 'longitude' => '7.1407322'],
            ['name' => 'Oudeschild', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '53.0389751', 'longitude' => '4.8479885'],
            ['name' => 'Oudeschip', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.430506', 'longitude' => '6.8233997'],
            ['name' => 'Oudeschoot', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.933158', 'longitude' => '5.9798679'],
            ['name' => 'Oudesluis', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.834414', 'longitude' => '4.8090952'],
            ['name' => 'Oudewater', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.024163', 'longitude' => '4.8684168'],
            ['name' => 'Oudezijl', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1858798', 'longitude' => '7.1921148'],
            ['name' => 'Oudkarspel', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7095702', 'longitude' => '4.8076765'],
            ['name' => 'Oudorp', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6303937', 'longitude' => '4.7736543'],
            ['name' => 'Oudwoude', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2833333', 'longitude' => '6.1166667'],
            ['name' => 'Ouwerkerk', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.6260288', 'longitude' => '3.9834204'],
            ['name' => 'Ouwster-Nijega', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9296763', 'longitude' => '5.8044253'],
            ['name' => 'Ouwsterhaule', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9389359', 'longitude' => '5.8135725'],
            ['name' => 'Overasselt', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7599398', 'longitude' => '5.7866459'],
            ['name' => 'Overberg', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.039517', 'longitude' => '5.4982362'],
            ['name' => 'Overdinkel', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.2402256', 'longitude' => '7.0335926'],
            ['name' => 'Overloon', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5715151', 'longitude' => '5.9476477'],
            ['name' => 'Overschild', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2821234', 'longitude' => '6.7853193'],
            ['name' => 'Overslag', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2031259', 'longitude' => '3.8914575'],
            ['name' => 'Overveen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3921054', 'longitude' => '4.6095975'],
            ['name' => 'Ovezande', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4297919', 'longitude' => '3.8216803'],
            ['name' => 'Paasloo', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.8133756', 'longitude' => '6.013115'],
            ['name' => 'Paesens', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.4015212', 'longitude' => '6.0849873'],
            ['name' => 'Pannerden', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8880305', 'longitude' => '6.0447439'],
            ['name' => 'Panningen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.3288575', 'longitude' => '5.9794342'],
            ['name' => 'Papekop', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0459814', 'longitude' => '4.8532079'],
            ['name' => 'Papendrecht', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8341363', 'longitude' => '4.7264907'],
            ['name' => 'Papenhoven', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.040833', 'longitude' => '5.780556'],
            ['name' => 'Papenvoort', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.952215', 'longitude' => '6.7026832'],
            ['name' => 'Parrega', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0187592', 'longitude' => '5.4776928'],
            ['name' => 'Paterswolde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1468755', 'longitude' => '6.5635713'],
            ['name' => 'Peest', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0601919', 'longitude' => '6.5011951'],
            ['name' => 'Peins', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.206274', 'longitude' => '5.5944189'],
            ['name' => 'Peize', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1476207', 'longitude' => '6.4955655'],
            ['name' => 'Peperga', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8484746', 'longitude' => '6.0507283'],
            ['name' => 'Pernis', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8887319', 'longitude' => '4.3890747'],
            ['name' => 'Persingen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8410511', 'longitude' => '5.9181207'],
            ['name' => 'Pesse', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7722444', 'longitude' => '6.4501941'],
            ['name' => 'Petten', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7645968', 'longitude' => '4.6615332'],
            ['name' => 'Philippine', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2826839', 'longitude' => '3.7587171'],
            ['name' => 'Piaam', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0385612', 'longitude' => '5.406829'],
            ['name' => 'Piershil', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.796384', 'longitude' => '4.315958'],
            ['name' => 'Pieterburen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.4007222', 'longitude' => '6.4538674'],
            ['name' => 'Pietersbierum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2157199', 'longitude' => '5.4764288'],
            ['name' => 'Pieterzijl', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.280892', 'longitude' => '6.2693964'],
            ['name' => 'Pijnacker', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0028001', 'longitude' => '4.4436686'],
            ['name' => 'Pingjum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1158288', 'longitude' => '5.4392565'],
            ['name' => 'Plasmolen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.7358346', 'longitude' => '5.9251617'],
            ['name' => 'Poederoijen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7846183', 'longitude' => '5.0788795'],
            ['name' => 'Poeldijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0230405', 'longitude' => '4.2187772'],
            ['name' => 'Polsbroek', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '51.9765277', 'longitude' => '4.850949'],
            ['name' => 'Poortugaal', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8679294', 'longitude' => '4.4010869'],
            ['name' => 'Poortvliet', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5446862', 'longitude' => '4.143358'],
            ['name' => 'Poppenwier', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0845118', 'longitude' => '5.7484015'],
            ['name' => 'Posterholt', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1226691', 'longitude' => '6.0334246'],
            ['name' => 'Prinsenbeek', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5992106', 'longitude' => '4.7110517'],
            ['name' => 'Puiflijk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8784055', 'longitude' => '5.5909275'],
            ['name' => 'Punthorst', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.613889', 'longitude' => '6.263333'],
            ['name' => 'Purmer', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4744038', 'longitude' => '5.0004082'],
            ['name' => 'Purmerend', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4958915', 'longitude' => '4.9341712'],
            ['name' => 'Purmerland', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4814429', 'longitude' => '4.925769'],
            ['name' => 'Puth', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9554323', 'longitude' => '5.8705487'],
            ['name' => 'Putte', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.358896', 'longitude' => '4.3957354'],
            ['name' => 'Putten', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2416782', 'longitude' => '5.5510244'],
            ['name' => 'Puttershoek', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8053785', 'longitude' => '4.5664733'],
            ['name' => 'Raalte', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3941105', 'longitude' => '6.2896378'],
            ['name' => 'Raamsdonk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6898836', 'longitude' => '4.9043163'],
            ['name' => 'Raamsdonksveer', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7051197', 'longitude' => '4.8748407'],
            ['name' => 'Raard', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3255822', 'longitude' => '5.9445867'],
            ['name' => 'Radewijk', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.570246', 'longitude' => '6.7106212'],
            ['name' => 'Radio Kootwijk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1745753', 'longitude' => '5.827017'],
            ['name' => 'Raerd', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0983382', 'longitude' => '5.760811'],
            ['name' => 'Randwijk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9529593', 'longitude' => '5.709109'],
            ['name' => 'Ransdaal', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8623355', 'longitude' => '5.8957573'],
            ['name' => 'Rasquert', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3683436', 'longitude' => '6.5172017'],
            ['name' => 'Ravenstein', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7967784', 'longitude' => '5.6515008'],
            ['name' => 'Ravenswaaij', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.95201', 'longitude' => '5.3271725'],
            ['name' => 'Ravenswoud', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9651208', 'longitude' => '6.3808774'],
            ['name' => 'Readtsjerk', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2600828', 'longitude' => '5.9218173'],
            ['name' => 'Reahûs', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.08372', 'longitude' => '5.63195'],
            ['name' => 'Reduzum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1169587', 'longitude' => '5.7853763'],
            ['name' => 'Reek', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7449838', 'longitude' => '5.6829659'],
            ['name' => 'Reeuwijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0459962', 'longitude' => '4.7235288'],
            ['name' => 'Reijmerstok', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8010119', 'longitude' => '5.8396199'],
            ['name' => 'Reitsum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3210197', 'longitude' => '5.8912098'],
            ['name' => 'Rekken', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0941369', 'longitude' => '6.723281'],
            ['name' => 'Renesse', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.73129', 'longitude' => '3.771445'],
            ['name' => 'Renkum', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9834947', 'longitude' => '5.7420526'],
            ['name' => 'Renswoude', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0746607', 'longitude' => '5.5381732'],
            ['name' => 'Ressen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8899741', 'longitude' => '5.8681436'],
            ['name' => 'Retranchement', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3481316', 'longitude' => '3.3852526'],
            ['name' => 'Reusel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3659873', 'longitude' => '5.1728762'],
            ['name' => 'Reutum', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3910739', 'longitude' => '6.8458257'],
            ['name' => 'Reuver', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2862173', 'longitude' => '6.0828226'],
            ['name' => 'Rha', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0540092', 'longitude' => '6.1451152'],
            ['name' => 'Rheden', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0057368', 'longitude' => '6.0279594'],
            ['name' => 'Rhee', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0326451', 'longitude' => '6.5661433'],
            ['name' => 'Rheeze', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5468903', 'longitude' => '6.581385'],
            ['name' => 'Rheezerveen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.569017', 'longitude' => '6.5311769'],
            ['name' => 'Rhenen', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '51.9687581', 'longitude' => '5.557913'],
            ['name' => 'Rhenoy', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8824694', 'longitude' => '5.1547505'],
            ['name' => 'Rhoon', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8685822', 'longitude' => '4.4189953'],
            ['name' => 'Ridderkerk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8530202', 'longitude' => '4.6175276'],
            ['name' => 'Ried', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2237365', 'longitude' => '5.5923017'],
            ['name' => 'Riel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5259901', 'longitude' => '5.0252716'],
            ['name' => 'Rien', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0959643', 'longitude' => '5.6578893'],
            ['name' => 'Riethoven', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3525213', 'longitude' => '5.3865427'],
            ['name' => 'Rietmolen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1406755', 'longitude' => '6.6627635'],
            ['name' => 'Rijen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5893499', 'longitude' => '4.929033'],
            ['name' => 'Rijkevoort', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6577927', 'longitude' => '5.8851558'],
            ['name' => 'Rijkevoort-De Walsert', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.646667', 'longitude' => '5.861111'],
            ['name' => 'Rijnsaterwoude', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.198906', 'longitude' => '4.6716523'],
            ['name' => 'Rijnsburg', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1892775', 'longitude' => '4.4431763'],
            ['name' => 'Rijpwetering', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.193109', 'longitude' => '4.5823688'],
            ['name' => 'Rijs', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8632514', 'longitude' => '5.4992868'],
            ['name' => 'Rijsbergen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5156637', 'longitude' => '4.7009847'],
            ['name' => 'Rijsenhout', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2620371', 'longitude' => '4.7127066'],
            ['name' => 'Rijssen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3120502', 'longitude' => '6.4974269'],
            ['name' => 'Rijswijk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9582502', 'longitude' => '5.3568429'],
            ['name' => 'Rijswijk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7984298', 'longitude' => '5.0241608'],
            ['name' => 'Rijswijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0355505', 'longitude' => '4.3480274'],
            ['name' => 'Rilland', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4168703', 'longitude' => '4.1808409'],
            ['name' => 'Rinsumageast', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2973163', 'longitude' => '5.9498906'],
            ['name' => 'Rips', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5504737', 'longitude' => '5.807514'],
            ['name' => 'Ritthem', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4513474', 'longitude' => '3.6260148'],
            ['name' => 'Rockanje', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8719333', 'longitude' => '4.0683056'],
            ['name' => 'Roden', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1338568', 'longitude' => '6.3999433'],
            ['name' => 'Roderesch', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1159237', 'longitude' => '6.4255404'],
            ['name' => 'Roderwolde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1685593', 'longitude' => '6.469976'],
            ['name' => 'Roelofarendsveen', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.2018801', 'longitude' => '4.6312247'],
            ['name' => 'Roermond', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1688665', 'longitude' => '6.0178725'],
            ['name' => 'Rogat', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6881001', 'longitude' => '6.2656138'],
            ['name' => 'Roggel', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2625256', 'longitude' => '5.9225139'],
            ['name' => 'Rohel', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9174277', 'longitude' => '5.8318126'],
            ['name' => 'Rolde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9871552', 'longitude' => '6.6469982'],
            ['name' => 'Roodeschool', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.4202348', 'longitude' => '6.7641787'],
            ['name' => 'Roosendaal', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4999035', 'longitude' => '4.4295504'],
            ['name' => 'Roosteren', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0827501', 'longitude' => '5.8159001'],
            ['name' => 'Rosmalen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.746765', 'longitude' => '5.4034816'],
            ['name' => 'Rossum', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8018021', 'longitude' => '5.3354909'],
            ['name' => 'Rossum', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3523703', 'longitude' => '6.9234513'],
            ['name' => 'Roswinkel', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8375134', 'longitude' => '7.0388792'],
            ['name' => 'Rotstergaast', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9004303', 'longitude' => '5.8937014'],
            ['name' => 'Rotsterhaule', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9227609', 'longitude' => '5.8449816'],
            ['name' => 'Rotterdam', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8907725', 'longitude' => '4.4273885'],
            ['name' => 'Rottevalle', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1460571', 'longitude' => '6.1052008'],
            ['name' => 'Rottum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3829417', 'longitude' => '6.6200842'],
            ['name' => 'Rottum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9356565', 'longitude' => '5.8917903'],
            ['name' => 'Rouveen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6158208', 'longitude' => '6.1790162'],
            ['name' => 'Rozenburg', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2817172', 'longitude' => '4.7377604'],
            ['name' => 'Rozenburg', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.904422', 'longitude' => '4.2471328'],
            ['name' => 'Rozendaal', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0097855', 'longitude' => '5.9665074'],
            ['name' => 'Rucphen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5335666', 'longitude' => '4.5603199'],
            ['name' => 'Ruigahuizen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8815405', 'longitude' => '5.5704592'],
            ['name' => 'Ruinen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.763737', 'longitude' => '6.3599286'],
            ['name' => 'Ruinerwold', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7224272', 'longitude' => '6.2477691'],
            ['name' => 'Rumpt', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8829567', 'longitude' => '5.1797875'],
            ['name' => 'Rutten', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.8063117', 'longitude' => '5.6972857'],
            ['name' => 'Ruurlo', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.081603', 'longitude' => '6.4548904'],
            ['name' => 'Ryptsjerk', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2244179', 'longitude' => '5.9159708'],
            ['name' => 'Saaksum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3135125', 'longitude' => '6.4181432'],
            ['name' => 'Saasveld', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.331452', 'longitude' => '6.8074325'],
            ['name' => 'Saaxumhuizen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3803878', 'longitude' => '6.4828482'],
            ['name' => 'Sambeek', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6356817', 'longitude' => '5.9650533'],
            ['name' => 'Sandfirden', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9881299', 'longitude' => '5.5209776'],
            ['name' => 'Santpoort-Noord', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.436914', 'longitude' => '4.6081788'],
            ['name' => 'Santpoort-Zuid', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4224968', 'longitude' => '4.6355674'],
            ['name' => 'Sappemeer', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1648257', 'longitude' => '6.7940614'],
            ['name' => 'Sas van Gent', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2276878', 'longitude' => '3.7999937'],
            ['name' => 'Sassenheim', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.2237737', 'longitude' => '4.5366712'],
            ['name' => 'Sauwerd', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.294304', 'longitude' => '6.5328391'],
            ['name' => 'Schagen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.77191', 'longitude' => '4.7987175'],
            ['name' => 'Schagerbrug', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.8015307', 'longitude' => '4.7558219'],
            ['name' => 'Schaijk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7484858', 'longitude' => '5.6297284'],
            ['name' => 'Schalkhaar', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.268486', 'longitude' => '6.1940083'],
            ['name' => 'Schalkwijk', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '51.9951885', 'longitude' => '5.187845'],
            ['name' => 'Schalsum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1981155', 'longitude' => '5.572159'],
            ['name' => 'Schardam', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5950121', 'longitude' => '5.0174519'],
            ['name' => 'Scharendijke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.7357017', 'longitude' => '3.8446523'],
            ['name' => 'Scharmer', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2045019', 'longitude' => '6.7063246'],
            ['name' => 'Scharnegoutum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0643261', 'longitude' => '5.6802174'],
            ['name' => 'Scharsterbrug', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9430397', 'longitude' => '5.7776424'],
            ['name' => 'Scharwoude', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6221832', 'longitude' => '5.0124124'],
            ['name' => 'Scheemda', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1763506', 'longitude' => '6.9723944'],
            ['name' => 'Scheerwolde', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.7568944', 'longitude' => '6.014545'],
            ['name' => 'Schellinkhout', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6359037', 'longitude' => '5.1215198'],
            ['name' => 'Schelluinen', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8419281', 'longitude' => '4.9253392'],
            ['name' => 'Schermerhorn', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6005503', 'longitude' => '4.8897767'],
            ['name' => 'Scherpenisse', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5463105', 'longitude' => '4.1040252'],
            ['name' => 'Scherpenzeel', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8317587', 'longitude' => '5.8754856'],
            ['name' => 'Scherpenzeel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0789297', 'longitude' => '5.4880645'],
            ['name' => 'Schettens', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0829415', 'longitude' => '5.4836023'],
            ['name' => 'Scheulder', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8294318', 'longitude' => '5.8426081'],
            ['name' => 'Schiedam', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9313584', 'longitude' => '4.4046645'],
            ['name' => 'Schiermonnikoog', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.4785962', 'longitude' => '6.1560311'],
            ['name' => 'Schijf', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4970253', 'longitude' => '4.5732357'],
            ['name' => 'Schijndel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6362209', 'longitude' => '5.450768'],
            ['name' => 'Schildwolde', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2317414', 'longitude' => '6.815061'],
            ['name' => 'Schimmert', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9064579', 'longitude' => '5.8261927'],
            ['name' => 'Schin op Geul', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8537836', 'longitude' => '5.873265'],
            ['name' => 'Schinnen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9436467', 'longitude' => '5.8793607'],
            ['name' => 'Schinveld', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9674943', 'longitude' => '5.9809574'],
            ['name' => 'Schipborg', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0720429', 'longitude' => '6.6685006'],
            ['name' => 'Schiphol', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3052778', 'longitude' => '4.7992528'],
            ['name' => 'Schiphol-Rijk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.279722', 'longitude' => '4.753889'],
            ['name' => 'Schipluiden', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.975149', 'longitude' => '4.3201488'],
            ['name' => 'Schokland', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.6439531', 'longitude' => '5.7736587'],
            ['name' => 'Schoondijke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3540194', 'longitude' => '3.5556505'],
            ['name' => 'Schoonebeek', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6626006', 'longitude' => '6.8838388'],
            ['name' => 'Schoonhoven', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9525204', 'longitude' => '4.8432204'],
            ['name' => 'Schoonloo', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9055688', 'longitude' => '6.7003997'],
            ['name' => 'Schoonoord', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8463259', 'longitude' => '6.756837'],
            ['name' => 'Schoonrewoerd', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9220123', 'longitude' => '5.1184369'],
            ['name' => 'Schoorl', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7054779', 'longitude' => '4.7053146'],
            ['name' => 'Schore', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4626485', 'longitude' => '3.998334'],
            ['name' => 'Schouwerzijl', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3320492', 'longitude' => '6.4502452'],
            ['name' => 'Schraard', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0807887', 'longitude' => '5.4512145'],
            ['name' => 'Schuinesloot', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6447125', 'longitude' => '6.5526705'],
            ['name' => 'Sebaldeburen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2206552', 'longitude' => '6.3094299'],
            ['name' => 'Seerijp', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3799642', 'longitude' => '5.2974874'],
            ['name' => 'Sellingen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '52.9457702', 'longitude' => '7.1455913'],
            ['name' => 'Serooskerke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.548611', 'longitude' => '3.595278'],
            ['name' => 'Sevenum', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.410634', 'longitude' => '6.0262189'],
            ['name' => 'Sexbierum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2173164', 'longitude' => '5.4843741'],
            ['name' => 'Sibculo', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4819795', 'longitude' => '6.6370606'],
            ['name' => 'Sibrandabuorren', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0683264', 'longitude' => '5.7208088'],
            ['name' => 'Sibrandahûs', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.316667', 'longitude' => '5.966667'],
            ['name' => 'Siddeburen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2475764', 'longitude' => '6.8643285'],
            ['name' => 'Siebengewald', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.6499329', 'longitude' => '6.1054976'],
            ['name' => 'Siegerswoude', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0926189', 'longitude' => '6.2174536'],
            ['name' => 'Sijbekarspel', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7121865', 'longitude' => '4.9764999'],
            ['name' => 'Silvolde', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9094896', 'longitude' => '6.3849034'],
            ['name' => 'Simonshaven', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.821815', 'longitude' => '4.2898095'],
            ['name' => 'Simpelveld', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8340269', 'longitude' => '5.9826108'],
            ['name' => 'Sinderen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9045837', 'longitude' => '6.4611313'],
            ['name' => 'Sint Agatha', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7133941', 'longitude' => '5.9103669'],
            ['name' => 'Sint Annaland', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5998713', 'longitude' => '4.1033185'],
            ['name' => 'Sint Annaparochie', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2764463', 'longitude' => '5.6570979'],
            ['name' => 'Sint Annen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2974996', 'longitude' => '6.6650544'],
            ['name' => 'Sint Anthonis', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6271613', 'longitude' => '5.8851934'],
            ['name' => 'Sint Geertruid', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.7956698', 'longitude' => '5.7653784'],
            ['name' => 'Sint Hubert', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6781424', 'longitude' => '5.8098778'],
            ['name' => 'Sint Jacobiparochie', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2728486', 'longitude' => '5.6087388'],
            ['name' => 'Sint Jansklooster', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6781926', 'longitude' => '6.0081125'],
            ['name' => 'Sint Jansteen', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2631795', 'longitude' => '4.0486905'],
            ['name' => 'Sint Joost', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1222355', 'longitude' => '5.9037639'],
            ['name' => 'Sint Kruis', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.272565', 'longitude' => '3.4950273'],
            ['name' => 'Sint Maarten', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7726894', 'longitude' => '4.7448499'],
            ['name' => 'Sint Maartensbrug', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7809681', 'longitude' => '4.7274984'],
            ['name' => 'Sint Maartensdijk', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5491448', 'longitude' => '4.0767226'],
            ['name' => 'Sint Maartensvlotbrug', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.784475', 'longitude' => '4.7086508'],
            ['name' => 'Sint Nicolaasga', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9243196', 'longitude' => '5.7406279'],
            ['name' => 'Sint Odiliënberg', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.15', 'longitude' => '6'],
            ['name' => 'Sint Pancras', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6655556', 'longitude' => '4.7867781'],
            ['name' => 'Sint Philipsland', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.6167888', 'longitude' => '4.16795'],
            ['name' => 'Sint Willebrord', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5517785', 'longitude' => '4.5897498'],
            ['name' => 'Sint-Michielsgestel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6410946', 'longitude' => '5.3592565'],
            ['name' => 'Sint-Oedenrode', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5519293', 'longitude' => '5.4473341'],
            ['name' => 'Sintjohannesga', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9363021', 'longitude' => '5.8659471'],
            ['name' => 'Sirjansland', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.6762875', 'longitude' => '4.0312695'],
            ['name' => 'Sittard', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0011723', 'longitude' => '5.8895328'],
            ['name' => 'Skingen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2015322', 'longitude' => '5.6175766'],
            ['name' => 'Slagharen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6268548', 'longitude' => '6.5571307'],
            ['name' => 'Slappeterp', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2130255', 'longitude' => '5.6218291'],
            ['name' => 'Sleen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7756717', 'longitude' => '6.8023989'],
            ['name' => 'Sleeuwijk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.810891', 'longitude' => '4.9511788'],
            ['name' => 'Slenaken', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.7686548', 'longitude' => '5.8613458'],
            ['name' => 'Sliedrecht', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8350697', 'longitude' => '4.7689529'],
            ['name' => 'Slijk-Ewijk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8849709', 'longitude' => '5.7882905'],
            ['name' => 'Slijkenburg', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8065575', 'longitude' => '5.8442817'],
            ['name' => 'Slochteren', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2122779', 'longitude' => '6.801653'],
            ['name' => 'Slootdorp', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.8451344', 'longitude' => '4.9686855'],
            ['name' => 'Sloten', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8945213', 'longitude' => '5.6457171'],
            ['name' => 'Sluis', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3086558', 'longitude' => '3.3879195'],
            ['name' => 'Sluiskil', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2777029', 'longitude' => '3.8366881'],
            ['name' => 'Smakt', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.5681813', 'longitude' => '6.0045218'],
            ['name' => 'Smalle Ee', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1036621', 'longitude' => '6.0183321'],
            ['name' => 'Smallebrugge', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9580538', 'longitude' => '5.6377756'],
            ['name' => 'Smilde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9491879', 'longitude' => '6.4466811'],
            ['name' => 'Snakkerburen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.220113', 'longitude' => '5.8096366'],
            ['name' => 'Sneek', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0223731', 'longitude' => '5.645198'],
            ['name' => 'Snelrewaard', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0282894', 'longitude' => '4.9001637'],
            ['name' => 'Snikzwaag', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9853496', 'longitude' => '5.7877901'],
            ['name' => 'Soerendonk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3018545', 'longitude' => '5.5741425'],
            ['name' => 'Soest', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1520423', 'longitude' => '5.3000385'],
            ['name' => 'Soesterberg', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1210918', 'longitude' => '5.2853468'],
            ['name' => 'Someren', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3554596', 'longitude' => '5.7017038'],
            ['name' => 'Sommelsdijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7510552', 'longitude' => '4.1492498'],
            ['name' => 'Son', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5009357', 'longitude' => '5.4667096'],
            ['name' => 'Sondel', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8711433', 'longitude' => '5.5976085'],
            ['name' => 'Sonnega', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8697601', 'longitude' => '5.9684037'],
            ['name' => 'Spaarndam', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4128782', 'longitude' => '4.6860272'],
            ['name' => 'Spaarndam-West', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.415', 'longitude' => '4.676944'],
            ['name' => 'Spanbroek', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6984009', 'longitude' => '4.9587439'],
            ['name' => 'Spanga', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8188502', 'longitude' => '5.8850429'],
            ['name' => 'Spankeren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0580435', 'longitude' => '6.1125359'],
            ['name' => 'Spannum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1428386', 'longitude' => '5.6076101'],
            ['name' => 'Spaubeek', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9348612', 'longitude' => '5.8428501'],
            ['name' => 'Spier', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8201732', 'longitude' => '6.469235'],
            ['name' => 'Spierdijk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6616759', 'longitude' => '4.9370628'],
            ['name' => 'Spijk', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3902595', 'longitude' => '6.8374185'],
            ['name' => 'Spijk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8494778', 'longitude' => '6.1535152'],
            ['name' => 'Spijkenisse', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8449437', 'longitude' => '4.3069723'],
            ['name' => 'Spijkerboor', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5383425', 'longitude' => '4.8322711'],
            ['name' => 'Spijkerboor', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.076993', 'longitude' => '6.7645658'],
            ['name' => 'Sprang-Capelle', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.680119', 'longitude' => '5.0113884'],
            ['name' => 'Sprundel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5353221', 'longitude' => '4.5930928'],
            ['name' => 'Spui', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2977464', 'longitude' => '3.8782696'],
            ['name' => 'Stad aan \'t Haringvliet', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7385339', 'longitude' => '4.2412443'],
            ['name' => 'Stadskanaal', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '52.9899378', 'longitude' => '6.9435889'],
            ['name' => 'Stampersgat', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6139275', 'longitude' => '4.4427261'],
            ['name' => 'Standdaarbuiten', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6133003', 'longitude' => '4.5135592'],
            ['name' => 'Staphorst', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6429144', 'longitude' => '6.1994944'],
            ['name' => 'Starnmeer', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.541944', 'longitude' => '4.793333'],
            ['name' => 'Startenhuizen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3739838', 'longitude' => '6.7075464'],
            ['name' => 'Stavenisse', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5861025', 'longitude' => '4.0122135'],
            ['name' => 'Stavoren', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8829456', 'longitude' => '5.3607068'],
            ['name' => 'Stedum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3223306', 'longitude' => '6.6932859'],
            ['name' => 'Steenbergen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5924423', 'longitude' => '4.3144548'],
            ['name' => 'Steenbergen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.099072', 'longitude' => '6.4080118'],
            ['name' => 'Steendam', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2748765', 'longitude' => '6.8423697'],
            ['name' => 'Steenderen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0643561', 'longitude' => '6.1896971'],
            ['name' => 'Steenenkamer', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2440677', 'longitude' => '6.1489797'],
            ['name' => 'Steensel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3781787', 'longitude' => '5.352071'],
            ['name' => 'Steenwijk', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.7989613', 'longitude' => '6.1342565'],
            ['name' => 'Steenwijkerwold', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.8045827', 'longitude' => '6.0647433'],
            ['name' => 'Stegeren', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5236417', 'longitude' => '6.508687'],
            ['name' => 'Steggerda', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8566917', 'longitude' => '6.0751422'],
            ['name' => 'Steijl', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.3332053', 'longitude' => '6.1219083'],
            ['name' => 'Stein', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9679738', 'longitude' => '5.7662196'],
            ['name' => 'Stellendam', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.806187', 'longitude' => '4.0244063'],
            ['name' => 'Sterksel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3506055', 'longitude' => '5.6118505'],
            ['name' => 'Stevensbeek', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6034193', 'longitude' => '5.9160981'],
            ['name' => 'Stevensweert', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.13123', 'longitude' => '5.8456817'],
            ['name' => 'Stieltjeskanaal', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6748679', 'longitude' => '6.8258857'],
            ['name' => 'Stiens', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2643997', 'longitude' => '5.752343'],
            ['name' => 'Stitswerd', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3608768', 'longitude' => '6.5992932'],
            ['name' => 'Stokkum', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8774173', 'longitude' => '6.2225361'],
            ['name' => 'Stolwijk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9736881', 'longitude' => '4.7721019'],
            ['name' => 'Stompetoren', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6128907', 'longitude' => '4.8216171'],
            ['name' => 'Stoutenburg', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1540746', 'longitude' => '5.4325516'],
            ['name' => 'Stoutenburg Noord', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.158056', 'longitude' => '5.464167'],
            ['name' => 'Stramproy', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1943225', 'longitude' => '5.722053'],
            ['name' => 'Streefkerk', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8998914', 'longitude' => '4.74488'],
            ['name' => 'Strijbeek', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5015194', 'longitude' => '4.7971903'],
            ['name' => 'Strijen', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7446835', 'longitude' => '4.5539197'],
            ['name' => 'Strijensas', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7145472', 'longitude' => '4.5858807'],
            ['name' => 'Stroe', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1862224', 'longitude' => '5.6939179'],
            ['name' => 'Stroobos', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2320746', 'longitude' => '6.2039053'],
            ['name' => 'Stuifzand', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7474721', 'longitude' => '6.49875'],
            ['name' => 'Sumar', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1776214', 'longitude' => '6.0024829'],
            ['name' => 'Surhuisterveen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1872937', 'longitude' => '6.1643051'],
            ['name' => 'Surhuizum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2048729', 'longitude' => '6.1790038'],
            ['name' => 'Susteren', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.0640999', 'longitude' => '5.8527448'],
            ['name' => 'Suwâld', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.18065', 'longitude' => '5.9228'],
            ['name' => 'Swalmen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2295456', 'longitude' => '6.046671'],
            ['name' => 'Sweikhuizen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9533396', 'longitude' => '5.8458946'],
            ['name' => 'Swichum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1539551', 'longitude' => '5.8186478'],
            ['name' => 'Swifterbant', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.5673148', 'longitude' => '5.6410931'],
            ['name' => 'Swolgen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4920154', 'longitude' => '6.1173012'],
            ['name' => 'Taarlo', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0331236', 'longitude' => '6.6250169'],
            ['name' => 'Teeffelen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7980878', 'longitude' => '5.4946541'],
            ['name' => 'Teerns', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1808429', 'longitude' => '5.8342596'],
            ['name' => 'Tegelen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.3352663', 'longitude' => '6.152407'],
            ['name' => 'Ten Post', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2967087', 'longitude' => '6.7293486'],
            ['name' => 'Ter Aar', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.164925', 'longitude' => '4.7087085'],
            ['name' => 'Ter Aard', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0285059', 'longitude' => '6.549913'],
            ['name' => 'Ter Apel', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '52.8771642', 'longitude' => '7.0592312'],
            ['name' => 'Ter Apelkanaal', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '52.9030766', 'longitude' => '7.0489563'],
            ['name' => 'Ter Heijde', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0299823', 'longitude' => '4.1677757'],
            ['name' => 'Ter Hole', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3161628', 'longitude' => '4.0368113'],
            ['name' => 'Ter Idzard', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9050559', 'longitude' => '6.0370666'],
            ['name' => 'Terband', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0060142', 'longitude' => '5.897299'],
            ['name' => 'Terborg', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9202661', 'longitude' => '6.3560252'],
            ['name' => 'Terheijden', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6443817', 'longitude' => '4.7512386'],
            ['name' => 'Terherne', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0410043', 'longitude' => '5.7814'],
            ['name' => 'Terkaple', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0136865', 'longitude' => '5.7894517'],
            ['name' => 'Termunten', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2969035', 'longitude' => '7.0461427'],
            ['name' => 'Termunterzijl', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3', 'longitude' => '7.033333'],
            ['name' => 'Ternaard', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3807711', 'longitude' => '5.965258'],
            ['name' => 'Terneuzen', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3078029', 'longitude' => '3.8397799'],
            ['name' => 'Teroele', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9350628', 'longitude' => '5.6934478'],
            ['name' => 'Terschuur', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1647835', 'longitude' => '5.5149033'],
            ['name' => 'Tersoal', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0746615', 'longitude' => '5.7365693'],
            ['name' => 'Terwispel', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0192697', 'longitude' => '6.0493237'],
            ['name' => 'Terwolde', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2836031', 'longitude' => '6.0990234'],
            ['name' => 'Teteringen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6100996', 'longitude' => '4.8236992'],
            ['name' => 'Teuge', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2354487', 'longitude' => '6.0489772'],
            ['name' => 'Thesinge', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2681438', 'longitude' => '6.6512343'],
            ['name' => 'Tholen', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5332946', 'longitude' => '4.2162383'],
            ['name' => 'Thorn', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1626128', 'longitude' => '5.8427213'],
            ['name' => 'Tiel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8683653', 'longitude' => '5.4074136'],
            ['name' => 'Tiendeveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.74672', 'longitude' => '6.5437401'],
            ['name' => 'Tienhoven', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1667429', 'longitude' => '5.082587'],
            ['name' => 'Tienhoven', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9601179', 'longitude' => '4.9445218'],
            ['name' => 'Tienray', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4953398', 'longitude' => '6.0926863'],
            ['name' => 'Tijnje', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.031338', 'longitude' => '5.9934442'],
            ['name' => 'Tilburg', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5924095', 'longitude' => '5.073913'],
            ['name' => 'Tilligte', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4046707', 'longitude' => '6.9503282'],
            ['name' => 'Tinallinge', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3572921', 'longitude' => '6.535116'],
            ['name' => 'Tinte', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8864771', 'longitude' => '4.1355882'],
            ['name' => 'Tirns', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.05892', 'longitude' => '5.6261417'],
            ['name' => 'Tjalhuizum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0468753', 'longitude' => '5.6140568'],
            ['name' => 'Tjalleberd', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9978296', 'longitude' => '5.9432282'],
            ['name' => 'Tjerkgaast', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9035576', 'longitude' => '5.6783033'],
            ['name' => 'Tjerkwerd', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0423532', 'longitude' => '5.5025371'],
            ['name' => 'Tjuchem', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2797996', 'longitude' => '6.8784014'],
            ['name' => 'Tolbert', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1714774', 'longitude' => '6.3590951'],
            ['name' => 'Toldijk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.053962', 'longitude' => '6.221237'],
            ['name' => 'Tolkamer', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.852073', 'longitude' => '6.1032046'],
            ['name' => 'Tollebeek', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.6785436', 'longitude' => '5.6771077'],
            ['name' => 'Tonden', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1379608', 'longitude' => '6.1323271'],
            ['name' => 'Toornwerd', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3538973', 'longitude' => '6.6359236'],
            ['name' => 'Tricht', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8901708', 'longitude' => '5.2655795'],
            ['name' => 'Triemen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2745312', 'longitude' => '6.0939959'],
            ['name' => 'Tripscompagnie', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.138056', 'longitude' => '6.825'],
            ['name' => 'Tubbergen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4089074', 'longitude' => '6.7854892'],
            ['name' => 'Tuil', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8226459', 'longitude' => '5.2398093'],
            ['name' => 'Tuitjenhorn', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7393604', 'longitude' => '4.7493132'],
            ['name' => 'Tuk', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.796389', 'longitude' => '6.094722'],
            ['name' => 'Tull en \'t Waal', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0013657', 'longitude' => '5.1336144'],
            ['name' => 'Tweede Exloërmond', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9166667', 'longitude' => '6.9666667'],
            ['name' => 'Tweede Valthermond', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8902525', 'longitude' => '7.0254193'],
            ['name' => 'Twello', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2372377', 'longitude' => '6.125357'],
            ['name' => 'Twijzel', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.233302', 'longitude' => '6.0906307'],
            ['name' => 'Twijzelerheide', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2409366', 'longitude' => '6.0436067'],
            ['name' => 'Twisk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7413549', 'longitude' => '5.0563358'],
            ['name' => 'Tynaarlo', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0784318', 'longitude' => '6.6145455'],
            ['name' => 'Tytsjerk', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2143699', 'longitude' => '5.9117022'],
            ['name' => 'Tzum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1588616', 'longitude' => '5.5633501'],
            ['name' => 'Tzummarum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2374865', 'longitude' => '5.5498319'],
            ['name' => 'Ubbena', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0450071', 'longitude' => '6.5729058'],
            ['name' => 'Ubbergen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8368067', 'longitude' => '5.9022384'],
            ['name' => 'Uddel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2577273', 'longitude' => '5.7824206'],
            ['name' => 'Uden', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6719817', 'longitude' => '5.5891305'],
            ['name' => 'Udenhout', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6108261', 'longitude' => '5.1439299'],
            ['name' => 'Uffelte', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7905962', 'longitude' => '6.2781653'],
            ['name' => 'Ugchelen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1771238', 'longitude' => '5.8931714'],
            ['name' => 'Uitdam', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4210268', 'longitude' => '5.0724962'],
            ['name' => 'Uitgeest', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5312254', 'longitude' => '4.7120459'],
            ['name' => 'Uithoorn', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2340482', 'longitude' => '4.8149669'],
            ['name' => 'Uithuizen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.406165', 'longitude' => '6.6628402'],
            ['name' => 'Uithuizermeeden', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.4143783', 'longitude' => '6.7255617'],
            ['name' => 'Uitwellingerga', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0033721', 'longitude' => '5.7053841'],
            ['name' => 'Uitwijk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7856212', 'longitude' => '5.0071044'],
            ['name' => 'Ulestraten', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9052194', 'longitude' => '5.7806749'],
            ['name' => 'Ulft', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8914526', 'longitude' => '6.3834136'],
            ['name' => 'Ulicoten', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4578947', 'longitude' => '4.8566909'],
            ['name' => 'Ulrum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3590648', 'longitude' => '6.3335726'],
            ['name' => 'Ulvenhout', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5346589', 'longitude' => '4.8176315'],
            ['name' => 'Ureterp', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0956086', 'longitude' => '6.1684547'],
            ['name' => 'Urk', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.6681031', 'longitude' => '5.634071'],
            ['name' => 'Urmond', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9904464', 'longitude' => '5.7769151'],
            ['name' => 'Ursem', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6213428', 'longitude' => '4.8762533'],
            ['name' => 'Usquert', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.4034398', 'longitude' => '6.6120412'],
            ['name' => 'Utrecht', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0709997', 'longitude' => '5.1489212'],
            ['name' => 'Vaals', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.7732182', 'longitude' => '6.0112743'],
            ['name' => 'Vaassen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2781239', 'longitude' => '5.9518594'],
            ['name' => 'Valburg', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9108668', 'longitude' => '5.7881438'],
            ['name' => 'Valkenburg', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1793927', 'longitude' => '4.4327928'],
            ['name' => 'Valkenburg', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8652306', 'longitude' => '5.8320515'],
            ['name' => 'Valkenswaard', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3150257', 'longitude' => '5.4465416'],
            ['name' => 'Valthe', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8454306', 'longitude' => '6.8941775'],
            ['name' => 'Valthermond', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8751593', 'longitude' => '6.948558'],
            ['name' => 'Varik', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8231362', 'longitude' => '5.368234'],
            ['name' => 'Varsselder-Veldhunten', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8835365', 'longitude' => '6.3441366'],
            ['name' => 'Varsseveld', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9435959', 'longitude' => '6.4630534'],
            ['name' => 'Vasse', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4347951', 'longitude' => '6.831258'],
            ['name' => 'Veelerveen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.0566004', 'longitude' => '7.1265808'],
            ['name' => 'Veen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7793516', 'longitude' => '5.1077955'],
            ['name' => 'Veendam', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1151034', 'longitude' => '6.8571941'],
            ['name' => 'Veenendaal', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0193461', 'longitude' => '5.5830274'],
            ['name' => 'Veenhuizen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0306682', 'longitude' => '6.3939878'],
            ['name' => 'Veeningen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6694862', 'longitude' => '6.3713321'],
            ['name' => 'Veenklooster', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2633242', 'longitude' => '6.1034188'],
            ['name' => 'Veenoord', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7145189', 'longitude' => '6.845464'],
            ['name' => 'Veere', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5482937', 'longitude' => '3.6660061'],
            ['name' => 'Veessen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.3773778', 'longitude' => '6.0893526'],
            ['name' => 'Vegelinsoord', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9993439', 'longitude' => '5.8636397'],
            ['name' => 'Veghel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6233461', 'longitude' => '5.5563902'],
            ['name' => 'Velddriel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7693183', 'longitude' => '5.3043655'],
            ['name' => 'Velden', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4145226', 'longitude' => '6.1644463'],
            ['name' => 'Veldhoven', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4299433', 'longitude' => '5.4072542'],
            ['name' => 'Velp', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9883654', 'longitude' => '5.9968287'],
            ['name' => 'Velp', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7492525', 'longitude' => '5.716923'],
            ['name' => 'Velsen-Noord', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.472747', 'longitude' => '4.6392466'],
            ['name' => 'Velsen-Zuid', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4605358', 'longitude' => '4.651855'],
            ['name' => 'Velserbroek', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4285923', 'longitude' => '4.667234'],
            ['name' => 'Ven-Zelderheide', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.7119985', 'longitude' => '6.0234434'],
            ['name' => 'Venebrugge', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5605572', 'longitude' => '6.6737839'],
            ['name' => 'Venhorst', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6083485', 'longitude' => '5.7384754'],
            ['name' => 'Venhuizen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6646778', 'longitude' => '5.2065474'],
            ['name' => 'Venlo', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4094401', 'longitude' => '6.0930958'],
            ['name' => 'Venray', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.5475119', 'longitude' => '5.9715216'],
            ['name' => 'Vessem', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4196789', 'longitude' => '5.2884532'],
            ['name' => 'Vethuizen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9131842', 'longitude' => '6.300888'],
            ['name' => 'Veulen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4828482', 'longitude' => '5.9554233'],
            ['name' => 'Vianen', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '51.9815011', 'longitude' => '5.0697869'],
            ['name' => 'Vianen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7177522', 'longitude' => '5.8599565'],
            ['name' => 'Vierakker', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1075872', 'longitude' => '6.2350546'],
            ['name' => 'Vierhouten', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.332086', 'longitude' => '5.8297801'],
            ['name' => 'Vierhuizen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3602891', 'longitude' => '6.2912261'],
            ['name' => 'Vierlingsbeek', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5964371', 'longitude' => '6.0071434'],
            ['name' => 'Vierpolders', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8790302', 'longitude' => '4.179654'],
            ['name' => 'Vijfhuizen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3524275', 'longitude' => '4.6825852'],
            ['name' => 'Vijlen', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.7887847', 'longitude' => '5.9632976'],
            ['name' => 'Vilsteren', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5109849', 'longitude' => '6.3520644'],
            ['name' => 'Vinkega', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.872999', 'longitude' => '6.1151444'],
            ['name' => 'Vinkel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7061566', 'longitude' => '5.4809234'],
            ['name' => 'Vinkenbuurt', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5786768', 'longitude' => '6.3358125'],
            ['name' => 'Vinkeveen', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.2150916', 'longitude' => '4.9348068'],
            ['name' => 'Visvliet', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2663232', 'longitude' => '6.2507037'],
            ['name' => 'Vlaardingen', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9266761', 'longitude' => '4.3164285'],
            ['name' => 'Vlagtwedde', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.0270253', 'longitude' => '7.1107879'],
            ['name' => 'Vledder', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8574253', 'longitude' => '6.2104423'],
            ['name' => 'Vledderveen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '52.9880354', 'longitude' => '7.0073682'],
            ['name' => 'Vledderveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8763431', 'longitude' => '6.187924'],
            ['name' => 'Vleuten', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0930262', 'longitude' => '5.0077233'],
            ['name' => 'Vlieland', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2501844', 'longitude' => '4.9514271'],
            ['name' => 'Vlierden', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4445635', 'longitude' => '5.7596074'],
            ['name' => 'Vlijmen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6986978', 'longitude' => '5.2092136'],
            ['name' => 'Vlissingen', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4732785', 'longitude' => '3.5913881'],
            ['name' => 'Vlist', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9809619', 'longitude' => '4.8171551'],
            ['name' => 'Vlodrop', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.1331277', 'longitude' => '6.0757908'],
            ['name' => 'Voerendaal', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8725871', 'longitude' => '5.9253165'],
            ['name' => 'Vogelenzang', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3196324', 'longitude' => '4.5780826'],
            ['name' => 'Vogelwaarde', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3247316', 'longitude' => '3.9775618'],
            ['name' => 'Volendam', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.496442', 'longitude' => '5.0478618'],
            ['name' => 'Volkel', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6428528', 'longitude' => '5.6546035'],
            ['name' => 'Vollenhove', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6734759', 'longitude' => '5.9625154'],
            ['name' => 'Vondelingenplaat', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8869', 'longitude' => '4.33'],
            ['name' => 'Voorburg', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0619392', 'longitude' => '4.3521668'],
            ['name' => 'Voorhout', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.2223012', 'longitude' => '4.4863318'],
            ['name' => 'Voorschoten', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1217577', 'longitude' => '4.4219431'],
            ['name' => 'Voorst', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1688539', 'longitude' => '6.1435287'],
            ['name' => 'Voorthuizen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1860962', 'longitude' => '5.605201'],
            ['name' => 'Vorchten', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.3985828', 'longitude' => '6.1068357'],
            ['name' => 'Vorden', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1044492', 'longitude' => '6.3140488'],
            ['name' => 'Vorstenbosch', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6534974', 'longitude' => '5.5510569'],
            ['name' => 'Vortum-Mullem', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6209888', 'longitude' => '5.9787141'],
            ['name' => 'Vragender', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.986733', 'longitude' => '6.6117406'],
            ['name' => 'Vredenheim', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9470985', 'longitude' => '6.6561129'],
            ['name' => 'Vredepeel', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.541458', 'longitude' => '5.8691665'],
            ['name' => 'Vreeland', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.2303508', 'longitude' => '5.0284187'],
            ['name' => 'Vries', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0766948', 'longitude' => '6.5783227'],
            ['name' => 'Vriescheloo', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.0707014', 'longitude' => '7.1148494'],
            ['name' => 'Vriezenveen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4128734', 'longitude' => '6.6069062'],
            ['name' => 'Vroomshoop', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.456752', 'longitude' => '6.5657522'],
            ['name' => 'Vrouwenakker', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.213967', 'longitude' => '4.7850891'],
            ['name' => 'Vrouwenparochie', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2800146', 'longitude' => '5.7030451'],
            ['name' => 'Vrouwenpolder', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5772562', 'longitude' => '3.6187496'],
            ['name' => 'Vught', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6765183', 'longitude' => '5.262223'],
            ['name' => 'Vuren', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8244417', 'longitude' => '5.0477201'],
            ['name' => 'Waaksens', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1099958', 'longitude' => '5.5379145'],
            ['name' => 'Waal', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.9381851', 'longitude' => '4.9009372'],
            ['name' => 'Waalre', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3916919', 'longitude' => '5.4940602'],
            ['name' => 'Waalwijk', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6740284', 'longitude' => '5.0481225'],
            ['name' => 'Waarde', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4184562', 'longitude' => '4.0681591'],
            ['name' => 'Waardenburg', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8316905', 'longitude' => '5.2570147'],
            ['name' => 'Waarder', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0615017', 'longitude' => '4.8200232'],
            ['name' => 'Waardhuizen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.7768855', 'longitude' => '5.0074388'],
            ['name' => 'Waarland', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.725898', 'longitude' => '4.8335986'],
            ['name' => 'Waaxens', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3563815', 'longitude' => '5.9213459'],
            ['name' => 'Wachtum', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7236641', 'longitude' => '6.7495309'],
            ['name' => 'Waddinxveen', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0352383', 'longitude' => '4.6348713'],
            ['name' => 'Wadenoijen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8741325', 'longitude' => '5.3728726'],
            ['name' => 'Wagenberg', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6646838', 'longitude' => '4.747925'],
            ['name' => 'Wagenborgen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.256161', 'longitude' => '6.9305903'],
            ['name' => 'Wageningen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9663978', 'longitude' => '5.6354531'],
            ['name' => 'Walem', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8663653', 'longitude' => '5.8676213'],
            ['name' => 'Walsoorden', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3814114', 'longitude' => '4.0276265'],
            ['name' => 'Wâlterswâld', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3', 'longitude' => '6.033333'],
            ['name' => 'Wamel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8775456', 'longitude' => '5.4576816'],
            ['name' => 'Wanneperveen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.7038368', 'longitude' => '6.1235013'],
            ['name' => 'Wanroij', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6565966', 'longitude' => '5.8221627'],
            ['name' => 'Wanssum', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.5363948', 'longitude' => '6.0756528'],
            ['name' => 'Wânswert', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3', 'longitude' => '5.85'],
            ['name' => 'Wapenveld', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.4299172', 'longitude' => '6.0725982'],
            ['name' => 'Wapse', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8576344', 'longitude' => '6.2655306'],
            ['name' => 'Wapserveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8274572', 'longitude' => '6.2330688'],
            ['name' => 'Warder', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5635314', 'longitude' => '5.0324222'],
            ['name' => 'Warffum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.393408', 'longitude' => '6.5592591'],
            ['name' => 'Warfhuizen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3424905', 'longitude' => '6.4255934'],
            ['name' => 'Warfstermolen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2955171', 'longitude' => '6.2329561'],
            ['name' => 'Warmenhuizen', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7226939', 'longitude' => '4.7384987'],
            ['name' => 'Warmond', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1917941', 'longitude' => '4.5379939'],
            ['name' => 'Warns', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8743192', 'longitude' => '5.4107648'],
            ['name' => 'Warnsveld', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1315582', 'longitude' => '6.2352007'],
            ['name' => 'Warstiens', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1613633', 'longitude' => '5.8627694'],
            ['name' => 'Warten', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1500391', 'longitude' => '5.8981573'],
            ['name' => 'Waskemeer', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0563837', 'longitude' => '6.2813745'],
            ['name' => 'Waspik', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.685585', 'longitude' => '4.9495377'],
            ['name' => 'Wassenaar', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1224859', 'longitude' => '4.4024704'],
            ['name' => 'Wateren', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9104343', 'longitude' => '6.2814045'],
            ['name' => 'Watergang', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4398855', 'longitude' => '4.9521153'],
            ['name' => 'Waterhuizen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1865585', 'longitude' => '6.6518275'],
            ['name' => 'Wateringen', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0192123', 'longitude' => '4.2870064'],
            ['name' => 'Waterlandkerkje', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3191569', 'longitude' => '3.5598595'],
            ['name' => 'Waverveen', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.2211049', 'longitude' => '4.8987891'],
            ['name' => 'Wedde', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.0697175', 'longitude' => '7.0748337'],
            ['name' => 'Weerselo', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3514479', 'longitude' => '6.8540934'],
            ['name' => 'Weert', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.2207937', 'longitude' => '5.6612402'],
            ['name' => 'Weesp', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2934588', 'longitude' => '5.0507624'],
            ['name' => 'Wehe-Den Hoorn', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3606579', 'longitude' => '6.4174547'],
            ['name' => 'Wehl', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9619155', 'longitude' => '6.2107418'],
            ['name' => 'Weidum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1460597', 'longitude' => '5.7439155'],
            ['name' => 'Weiteveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6714283', 'longitude' => '6.9988843'],
            ['name' => 'Wekerom', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1123738', 'longitude' => '5.7152647'],
            ['name' => 'Well', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7444609', 'longitude' => '5.204966'],
            ['name' => 'Well', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.5490028', 'longitude' => '6.0898146'],
            ['name' => 'Wellerlooi', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.5348134', 'longitude' => '6.1368845'],
            ['name' => 'Welsum', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3361006', 'longitude' => '6.0901814'],
            ['name' => 'Wemeldinge', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5167534', 'longitude' => '3.9964784'],
            ['name' => 'Wenum Wiesel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2446684', 'longitude' => '5.9278042'],
            ['name' => 'Wergea', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1519991', 'longitude' => '5.8468646'],
            ['name' => 'Werkendam', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.8081653', 'longitude' => '4.891848'],
            ['name' => 'Werkhoven', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0232139', 'longitude' => '5.2437838'],
            ['name' => 'Wernhout', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4558841', 'longitude' => '4.6431964'],
            ['name' => 'Wervershoof', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7308539', 'longitude' => '5.1521926'],
            ['name' => 'Wesepe', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3310595', 'longitude' => '6.213719'],
            ['name' => 'Wessem', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.160396', 'longitude' => '5.8814392'],
            ['name' => 'West-Graftdijk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5542536', 'longitude' => '4.7950025'],
            ['name' => 'West-Terschelling', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3627053', 'longitude' => '5.2168932'],
            ['name' => 'Westbeemster', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5752469', 'longitude' => '4.8995178'],
            ['name' => 'Westbroek', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1515898', 'longitude' => '5.1279711'],
            ['name' => 'Westdorp', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9046028', 'longitude' => '6.7669194'],
            ['name' => 'Westdorpe', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2335278', 'longitude' => '3.8303218'],
            ['name' => 'Westendorp', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9502975', 'longitude' => '6.4132311'],
            ['name' => 'Westerbeek', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5824394', 'longitude' => '5.8639128'],
            ['name' => 'Westerbork', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8509512', 'longitude' => '6.6057445'],
            ['name' => 'Westerbroek', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1841159', 'longitude' => '6.6867075'],
            ['name' => 'Westeremden', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3433579', 'longitude' => '6.7114019'],
            ['name' => 'Westergeest', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2908134', 'longitude' => '6.0847402'],
            ['name' => 'Westerhaar-Vriezenveensewijk', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.4474666', 'longitude' => '6.6340956'],
            ['name' => 'Westerhoven', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.3314776', 'longitude' => '5.403675'],
            ['name' => 'Westerland', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.89157', 'longitude' => '4.9271036'],
            ['name' => 'Westerlee', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1543038', 'longitude' => '6.9954192'],
            ['name' => 'Westernieland', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.4012414', 'longitude' => '6.483094'],
            ['name' => 'Westervelde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0541077', 'longitude' => '6.4437503'],
            ['name' => 'Westervoort', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9470135', 'longitude' => '5.9745201'],
            ['name' => 'Westerwijtwerd', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3339842', 'longitude' => '6.6445489'],
            ['name' => 'Westhem', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0156183', 'longitude' => '5.5500441'],
            ['name' => 'Westhoek', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2760097', 'longitude' => '5.5607068'],
            ['name' => 'Westkapelle', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5292911', 'longitude' => '3.4405846'],
            ['name' => 'Westknollendam', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5178843', 'longitude' => '4.7866064'],
            ['name' => 'Westmaas', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7869707', 'longitude' => '4.475239'],
            ['name' => 'Westwoud', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6849913', 'longitude' => '5.1342075'],
            ['name' => 'Westzaan', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4642168', 'longitude' => '4.7719876'],
            ['name' => 'Wetering', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.7611021', 'longitude' => '5.9933761'],
            ['name' => 'Weteringbrug', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.2220328', 'longitude' => '4.6461529'],
            ['name' => 'Wetsens', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.3474779', 'longitude' => '6.0332484'],
            ['name' => 'Wetsinge', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.300556', 'longitude' => '6.530556'],
            ['name' => 'Weurt', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8570535', 'longitude' => '5.8161152'],
            ['name' => 'Wezep', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.46246', 'longitude' => '6.0011665'],
            ['name' => 'Wezup', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8120962', 'longitude' => '6.719235'],
            ['name' => 'Wezuperbrug', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8404098', 'longitude' => '6.7206171'],
            ['name' => 'Wichmond', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0900691', 'longitude' => '6.2596307'],
            ['name' => 'Wier', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2512191', 'longitude' => '5.6237296'],
            ['name' => 'Wierden', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3385392', 'longitude' => '6.5737318'],
            ['name' => 'Wieringerwaard', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.8356223', 'longitude' => '4.8624722'],
            ['name' => 'Wieringerwerf', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.8501776', 'longitude' => '5.024066'],
            ['name' => 'Wierum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.4013718', 'longitude' => '6.0159007'],
            ['name' => 'Wieuwerd', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1097084', 'longitude' => '5.6897079'],
            ['name' => 'Wijchen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8003914', 'longitude' => '5.7241403'],
            ['name' => 'Wijckel', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8889663', 'longitude' => '5.6247945'],
            ['name' => 'Wijdenes', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6364914', 'longitude' => '5.157782'],
            ['name' => 'Wijdewormer', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4873869', 'longitude' => '4.8597355'],
            ['name' => 'Wijhe', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.387959', 'longitude' => '6.1350152'],
            ['name' => 'Wijk aan Zee', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4916911', 'longitude' => '4.593325'],
            ['name' => 'Wijk bij Duurstede', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '51.9786838', 'longitude' => '5.372711'],
            ['name' => 'Wijk en Aalburg', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.75', 'longitude' => '5.133333'],
            ['name' => 'Wijlre', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8328661', 'longitude' => '5.89428'],
            ['name' => 'Wijnaldum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1956574', 'longitude' => '5.4597788'],
            ['name' => 'Wijnandsrade', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9053628', 'longitude' => '5.8836304'],
            ['name' => 'Wijnbergen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9331305', 'longitude' => '6.2743088'],
            ['name' => 'Wijngaarden', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8449757', 'longitude' => '4.7639776'],
            ['name' => 'Wijnjewoude', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0567668', 'longitude' => '6.2026623'],
            ['name' => 'Wijster', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8157994', 'longitude' => '6.5144886'],
            ['name' => 'Wilbertoord', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.655076', 'longitude' => '5.7739829'],
            ['name' => 'Wildervank', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.073946', 'longitude' => '6.8586112'],
            ['name' => 'Wilhelminadorp', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5292075', 'longitude' => '3.8968798'],
            ['name' => 'Wilhelminaoord', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8572074', 'longitude' => '6.1666239'],
            ['name' => 'Willemsoord', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.8252656', 'longitude' => '6.0624376'],
            ['name' => 'Willemstad', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6919469', 'longitude' => '4.4379073'],
            ['name' => 'Wilnis', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1956103', 'longitude' => '4.9041875'],
            ['name' => 'Wilp', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.2192375', 'longitude' => '6.1515414'],
            ['name' => 'Wilsum', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5293995', 'longitude' => '5.9634435'],
            ['name' => 'Winde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1268765', 'longitude' => '6.527232'],
            ['name' => 'Windraak', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.9723785', 'longitude' => '5.8890634'],
            ['name' => 'Winkel', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7546858', 'longitude' => '4.9024413'],
            ['name' => 'Winneweer', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3105523', 'longitude' => '6.744934'],
            ['name' => 'Winschoten', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1532753', 'longitude' => '7.0364405'],
            ['name' => 'Winssen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8817876', 'longitude' => '5.7067548'],
            ['name' => 'Winsum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.329602', 'longitude' => '6.5251767'],
            ['name' => 'Winsum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1527192', 'longitude' => '5.6326533'],
            ['name' => 'Wintelre', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4436419', 'longitude' => '5.340608'],
            ['name' => 'Winterswijk', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9866275', 'longitude' => '6.7172318'],
            ['name' => 'Winterswijk Brinkheurne', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9504426', 'longitude' => '6.7457105'],
            ['name' => 'Winterswijk Corle', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9633551', 'longitude' => '6.6516469'],
            ['name' => 'Winterswijk Henxel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9819552', 'longitude' => '6.7558951'],
            ['name' => 'Winterswijk Huppel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.002875', 'longitude' => '6.7585034'],
            ['name' => 'Winterswijk Kotten', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9384239', 'longitude' => '6.7698806'],
            ['name' => 'Winterswijk Meddo', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0126958', 'longitude' => '6.7049291'],
            ['name' => 'Winterswijk Miste', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9444578', 'longitude' => '6.6601764'],
            ['name' => 'Winterswijk Ratum', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9769898', 'longitude' => '6.8099513'],
            ['name' => 'Winterswijk Woold', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.925388', 'longitude' => '6.7193026'],
            ['name' => 'Wirdum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3232731', 'longitude' => '6.7860239'],
            ['name' => 'Wirdum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1500314', 'longitude' => '5.8050965'],
            ['name' => 'Wissenkerke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5851404', 'longitude' => '3.7457121'],
            ['name' => 'Witharen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5580135', 'longitude' => '6.3958443'],
            ['name' => 'Witmarsum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1023274', 'longitude' => '5.4667442'],
            ['name' => 'Witte Paarden', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.8094237', 'longitude' => '6.0777804'],
            ['name' => 'Wittelte', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8294057', 'longitude' => '6.3073113'],
            ['name' => 'Wittem', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '50.8137818', 'longitude' => '5.9121234'],
            ['name' => 'Witteveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8135919', 'longitude' => '6.66051'],
            ['name' => 'Wjelsryp', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1666521', 'longitude' => '5.606909'],
            ['name' => 'Woensdrecht', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4292475', 'longitude' => '4.3047078'],
            ['name' => 'Woerden', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0825062', 'longitude' => '4.8461786'],
            ['name' => 'Woerdense Verlaat', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1479399', 'longitude' => '4.8708189'],
            ['name' => 'Wognum', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6818409', 'longitude' => '5.0228454'],
            ['name' => 'Woldendorp', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.273195', 'longitude' => '7.0297912'],
            ['name' => 'Wolfheze', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0024191', 'longitude' => '5.7861376'],
            ['name' => 'Wolphaartsdijk', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5299685', 'longitude' => '3.8218161'],
            ['name' => 'Wolsum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0364094', 'longitude' => '5.545277'],
            ['name' => 'Woltersum', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2708216', 'longitude' => '6.7315116'],
            ['name' => 'Wolvega', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.8763149', 'longitude' => '6.0152733'],
            ['name' => 'Wommels', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1081532', 'longitude' => '5.5872898'],
            ['name' => 'Wons', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.0839813', 'longitude' => '5.423212'],
            ['name' => 'Workum', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9803166', 'longitude' => '5.4495924'],
            ['name' => 'Wormer', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4986623', 'longitude' => '4.8124621'],
            ['name' => 'Wormerveer', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4903502', 'longitude' => '4.7980674'],
            ['name' => 'Woubrugge', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1687819', 'longitude' => '4.6375651'],
            ['name' => 'Woudbloem', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2171156', 'longitude' => '6.7381356'],
            ['name' => 'Woudenberg', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.0821751', 'longitude' => '5.4265952'],
            ['name' => 'Woudrichem', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.8170069', 'longitude' => '5.0037508'],
            ['name' => 'Woudsend', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9427599', 'longitude' => '5.6287027'],
            ['name' => 'Wouw', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5218976', 'longitude' => '4.3887158'],
            ['name' => 'Wouwse Plantage', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.4842696', 'longitude' => '4.3888071'],
            ['name' => 'Wyns', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.2514265', 'longitude' => '5.8323263'],
            ['name' => 'Wytgaard', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.140833', 'longitude' => '5.783889'],
            ['name' => 'Yde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1138301', 'longitude' => '6.5906939'],
            ['name' => 'Yerseke', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.4929292', 'longitude' => '4.0486617'],
            ['name' => 'Ysselsteyn', 'province_name' => 'Limburg', 'province_code' => 'LI', 'latitude' => '51.4898334', 'longitude' => '5.8968362'],
            ['name' => 'Zaamslag', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.3127295', 'longitude' => '3.911686'],
            ['name' => 'Zaandam', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4709411', 'longitude' => '4.826445'],
            ['name' => 'Zaandijk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4740433', 'longitude' => '4.8028179'],
            ['name' => 'Zalk', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5206144', 'longitude' => '6.0088264'],
            ['name' => 'Zaltbommel', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.7973454', 'longitude' => '5.2507036'],
            ['name' => 'Zandberg', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9185419', 'longitude' => '7.025768'],
            ['name' => 'Zandeweer', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3875127', 'longitude' => '6.6811208'],
            ['name' => 'Zandhuizen', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '52.9117216', 'longitude' => '6.1526872'],
            ['name' => 'Zandpol', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6942061', 'longitude' => '6.8665361'],
            ['name' => 'Zandvoort', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3722842', 'longitude' => '4.5544884'],
            ['name' => 'Zeddam', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9033324', 'longitude' => '6.2583142'],
            ['name' => 'Zeegse', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0687007', 'longitude' => '6.6455437'],
            ['name' => 'Zeeland', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6971981', 'longitude' => '5.6733091'],
            ['name' => 'Zeerijp', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3479644', 'longitude' => '6.7621522'],
            ['name' => 'Zeewolde', 'province_name' => 'Flevoland', 'province_code' => 'FL', 'latitude' => '52.3582468', 'longitude' => '5.5106628'],
            ['name' => 'Zegge', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.5568408', 'longitude' => '4.5184235'],
            ['name' => 'Zegveld', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.1116787', 'longitude' => '4.8439706'],
            ['name' => 'Zeijen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0473498', 'longitude' => '6.5465287'],
            ['name' => 'Zeijerveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0154757', 'longitude' => '6.5171068'],
            ['name' => 'Zeijerveld', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0358294', 'longitude' => '6.5227203'],
            ['name' => 'Zeist', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '52.066952', 'longitude' => '5.2407431'],
            ['name' => 'Zelhem', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0059816', 'longitude' => '6.3495613'],
            ['name' => 'Zenderen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3231896', 'longitude' => '6.7258119'],
            ['name' => 'Zennewijnen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8581307', 'longitude' => '5.4121898'],
            ['name' => 'Zetten', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9300306', 'longitude' => '5.7122595'],
            ['name' => 'Zevenaar', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9212768', 'longitude' => '6.0625029'],
            ['name' => 'Zevenbergen', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6374425', 'longitude' => '4.6221579'],
            ['name' => 'Zevenbergschen Hoek', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.6685998', 'longitude' => '4.7016567'],
            ['name' => 'Zevenhoven', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1802606', 'longitude' => '4.7817564'],
            ['name' => 'Zevenhuizen', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0116076', 'longitude' => '4.5876983'],
            ['name' => 'Zevenhuizen', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1264573', 'longitude' => '6.3455661'],
            ['name' => 'Zierikzee', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.6587274', 'longitude' => '3.9282317'],
            ['name' => 'Zieuwent', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.0034671', 'longitude' => '6.5196681'],
            ['name' => 'Zijderveld', 'province_name' => 'Utrecht', 'province_code' => 'UT', 'latitude' => '51.9434316', 'longitude' => '5.1390481'],
            ['name' => 'Zijdewind', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.7431992', 'longitude' => '4.8398995'],
            ['name' => 'Zijldijk', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3939695', 'longitude' => '6.7570084'],
            ['name' => 'Zoelen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9120268', 'longitude' => '5.4022618'],
            ['name' => 'Zoelmond', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.9428408', 'longitude' => '5.3096745'],
            ['name' => 'Zoetermeer', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.0642748', 'longitude' => '4.5367495'],
            ['name' => 'Zoeterwoude', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1336619', 'longitude' => '4.52848'],
            ['name' => 'Zonnemaire', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.7130521', 'longitude' => '3.9518196'],
            ['name' => 'Zorgvlied', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.9216165', 'longitude' => '6.2538379'],
            ['name' => 'Zoutelande', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.5023416', 'longitude' => '3.4867275'],
            ['name' => 'Zoutkamp', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3380226', 'longitude' => '6.3031143'],
            ['name' => 'Zuid-Beijerland', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.7507077', 'longitude' => '4.3690917'],
            ['name' => 'Zuid-Scharwoude', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6889687', 'longitude' => '4.7943409'],
            ['name' => 'Zuidbroek', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.1704058', 'longitude' => '6.8621731'],
            ['name' => 'Zuiddorpe', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.2345512', 'longitude' => '3.903091'],
            ['name' => 'Zuidermeer', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6644734', 'longitude' => '4.9761474'],
            ['name' => 'Zuiderwoude', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.4321039', 'longitude' => '5.033652'],
            ['name' => 'Zuidhorn', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2431482', 'longitude' => '6.4081044'],
            ['name' => 'Zuidlaarderveen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.1044897', 'longitude' => '6.7495445'],
            ['name' => 'Zuidland', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8220118', 'longitude' => '4.2592753'],
            ['name' => 'Zuidlaren', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0779455', 'longitude' => '6.7037605'],
            ['name' => 'Zuidoostbeemster', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.5151991', 'longitude' => '4.9421222'],
            ['name' => 'Zuidschermer', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6117078', 'longitude' => '4.7842644'],
            ['name' => 'Zuidveen', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.7779722', 'longitude' => '6.1061692'],
            ['name' => 'Zuidveld', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8661056', 'longitude' => '6.6358873'],
            ['name' => 'Zuidvelde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '53.0448902', 'longitude' => '6.4577808'],
            ['name' => 'Zuidwolde', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.6743159', 'longitude' => '6.4258818'],
            ['name' => 'Zuidwolde', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.2606799', 'longitude' => '6.5923127'],
            ['name' => 'Zuidzande', 'province_name' => 'Zeeland', 'province_code' => 'ZE', 'latitude' => '51.341308', 'longitude' => '3.4517718'],
            ['name' => 'Zuilichem', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '51.8080071', 'longitude' => '5.1358349'],
            ['name' => 'Zuna', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.3296389', 'longitude' => '6.5084591'],
            ['name' => 'Zundert', 'province_name' => 'Noord-Brabant', 'province_code' => 'NB', 'latitude' => '51.492033', 'longitude' => '4.6333833'],
            ['name' => 'Zurich', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1111778', 'longitude' => '5.3947511'],
            ['name' => 'Zutphen', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1196305', 'longitude' => '6.2341997'],
            ['name' => 'Zuurdijk', 'province_name' => 'Groningen', 'province_code' => 'GR', 'latitude' => '53.3376067', 'longitude' => '6.3770336'],
            ['name' => 'Zwaag', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6671969', 'longitude' => '5.073672'],
            ['name' => 'Zwaagdijk', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.6822817', 'longitude' => '5.0756817'],
            ['name' => 'Zwaanshoek', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.3128404', 'longitude' => '4.6175817'],
            ['name' => 'Zwagerbosch', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.246504', 'longitude' => '6.0467823'],
            ['name' => 'Zwammerdam', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '52.1055397', 'longitude' => '4.7292718'],
            ['name' => 'Zwanenburg', 'province_name' => 'Noord-Holland', 'province_code' => 'NH', 'latitude' => '52.380918', 'longitude' => '4.7380998'],
            ['name' => 'Zwartebroek', 'province_name' => 'Gelderland', 'province_code' => 'GE', 'latitude' => '52.1791133', 'longitude' => '5.5031896'],
            ['name' => 'Zwartemeer', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7201947', 'longitude' => '7.0416848'],
            ['name' => 'Zwartewaal', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8835357', 'longitude' => '4.2200928'],
            ['name' => 'Zwartsluis', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.6408691', 'longitude' => '6.0703159'],
            ['name' => 'Zweeloo', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7943878', 'longitude' => '6.7306765'],
            ['name' => 'Zweins', 'province_name' => 'Friesland', 'province_code' => 'FR', 'latitude' => '53.1909074', 'longitude' => '5.605222'],
            ['name' => 'Zwiggelte', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.8731378', 'longitude' => '6.587324'],
            ['name' => 'Zwijndrecht', 'province_name' => 'Zuid-Holland', 'province_code' => 'ZH', 'latitude' => '51.8069479', 'longitude' => '4.6114966'],
            ['name' => 'Zwinderen', 'province_name' => 'Drenthe', 'province_code' => 'DR', 'latitude' => '52.7266049', 'longitude' => '6.6765411'],
            ['name' => 'Zwolle', 'province_name' => 'Overijssel', 'province_code' => 'OV', 'latitude' => '52.5534793', 'longitude' => '6.0558928'],
        ];

		protected static $aProvinceNames = [
			['name' => 'Drenthe', 'code' => 'DR'],
			['name' => 'Flevoland', 'code' => 'FL'],
			['name' => 'Friesland', 'code' => 'FR'],
			['name' => 'Gelderland', 'code' => 'GE'],
			['name' => 'Groningen', 'code' => 'GR'],
			['name' => 'Limburg', 'code' => 'LI'],
			['name' => 'Noord-Brabant', 'code' => 'NB'],
			['name' => 'Noord-Holland', 'code' => 'NH'],
			['name' => 'Overijssel', 'code' => 'OV'],
			['name' => 'Utrecht', 'code' => 'UT'],
			['name' => 'Zeeland', 'code' => 'ZE'],
			['name' => 'Zuid-Holland', 'code' => 'ZH']
		];

		protected static $aCountryNames = [
			'AD' => ['code' => 'AD', 'label_en-us' => 'Andorra', 'label_nl-nl' => 'Andorra'],
			'AE' => ['code' => 'AE', 'label_en-us' => 'United Arab Emirates', 'label_nl-nl' => 'Verenigde Arabische Emiraten'],
			'AF' => ['code' => 'AF', 'label_en-us' => 'Afghanistan', 'label_nl-nl' => 'Afghanistan'],
			'AG' => ['code' => 'AG', 'label_en-us' => 'Antigua and Barbuda', 'label_nl-nl' => 'Antigua en Barbuda'],
			'AI' => ['code' => 'AI', 'label_en-us' => 'Anguilla', 'label_nl-nl' => 'Anguilla'],
			'AL' => ['code' => 'AL', 'label_en-us' => 'Albania', 'label_nl-nl' => 'Albanië'],
			'AM' => ['code' => 'AM', 'label_en-us' => 'Armenia', 'label_nl-nl' => 'Armenië'],
			'AO' => ['code' => 'AO', 'label_en-us' => 'Angola', 'label_nl-nl' => 'Angola'],
			'AQ' => ['code' => 'AQ', 'label_en-us' => 'Antarctica', 'label_nl-nl' => 'Antarctica'],
			'AR' => ['code' => 'AR', 'label_en-us' => 'Argentina', 'label_nl-nl' => 'Argentinië'],
			'AS' => ['code' => 'AS', 'label_en-us' => 'American Samoa', 'label_nl-nl' => 'Amerikaans-Samoa'],
			'AT' => ['code' => 'AT', 'label_en-us' => 'Austria', 'label_nl-nl' => 'Oostenrijk'],
			'AU' => ['code' => 'AU', 'label_en-us' => 'Australia', 'label_nl-nl' => 'Australië'],
			'AW' => ['code' => 'AW', 'label_en-us' => 'Aruba', 'label_nl-nl' => 'Aruba'],
			'AX' => ['code' => 'AX', 'label_en-us' => 'Åland Islands', 'label_nl-nl' => 'Åland'],
			'AZ' => ['code' => 'AZ', 'label_en-us' => 'Azerbaijan', 'label_nl-nl' => 'Azerbeidzjan'],
			'BA' => ['code' => 'BA', 'label_en-us' => 'Bosnia and Herzegovina', 'label_nl-nl' => 'Bosnië en Herzegovina'],
			'BB' => ['code' => 'BB', 'label_en-us' => 'Barbados', 'label_nl-nl' => 'Barbados'],
			'BD' => ['code' => 'BD', 'label_en-us' => 'Bangladesh', 'label_nl-nl' => 'Bangladesh'],
			'BE' => ['code' => 'BE', 'label_en-us' => 'Belgium', 'label_nl-nl' => 'België'],
			'BF' => ['code' => 'BF', 'label_en-us' => 'Burkina Faso', 'label_nl-nl' => 'Burkina Faso'],
			'BG' => ['code' => 'BG', 'label_en-us' => 'Bulgaria', 'label_nl-nl' => 'Bulgarije'],
			'BH' => ['code' => 'BH', 'label_en-us' => 'Bahrain', 'label_nl-nl' => 'Bahrein'],
			'BI' => ['code' => 'BI', 'label_en-us' => 'Burundi', 'label_nl-nl' => 'Burundi'],
			'BJ' => ['code' => 'BJ', 'label_en-us' => 'Benin', 'label_nl-nl' => 'Benin'],
			'BL' => ['code' => 'BL', 'label_en-us' => 'Saint Barthélemy', 'label_nl-nl' => 'Saint-Barthélemy'],
			'BM' => ['code' => 'BM', 'label_en-us' => 'Bermuda', 'label_nl-nl' => 'Bermuda'],
			'BN' => ['code' => 'BN', 'label_en-us' => 'Brunei Darussalam', 'label_nl-nl' => 'Brunei'],
			'BO' => ['code' => 'BO', 'label_en-us' => 'Bolivia (Plurinational State of)', 'label_nl-nl' => 'Bolivia'],
			'BQ' => ['code' => 'BQ', 'label_en-us' => 'Bonaire, Sint Eustatius and Saba', 'label_nl-nl' => 'Bonaire, Sint Eustatius en Saba'],
			'BR' => ['code' => 'BR', 'label_en-us' => 'Brazil', 'label_nl-nl' => 'Brazilië'],
			'BS' => ['code' => 'BS', 'label_en-us' => 'Bahamas', 'label_nl-nl' => 'Bahama\'s'],
			'BT' => ['code' => 'BT', 'label_en-us' => 'Bhutan', 'label_nl-nl' => 'Bhutan'],
			'BV' => ['code' => 'BV', 'label_en-us' => 'Bouvet Island', 'label_nl-nl' => 'Bouvet'],
			'BW' => ['code' => 'BW', 'label_en-us' => 'Botswana', 'label_nl-nl' => 'Botswana'],
			'BY' => ['code' => 'BY', 'label_en-us' => 'Belarus', 'label_nl-nl' => 'Wit-Rusland'],
			'BZ' => ['code' => 'BZ', 'label_en-us' => 'Belize', 'label_nl-nl' => 'Belize'],
			'CA' => ['code' => 'CA', 'label_en-us' => 'Canada', 'label_nl-nl' => 'Canada'],
			'CC' => ['code' => 'CC', 'label_en-us' => 'Cocos (Keeling) Islands', 'label_nl-nl' => 'Cocoseilanden'],
			'CD' => ['code' => 'CD', 'label_en-us' => 'Congo, Democratic Republic of the', 'label_nl-nl' => 'Democratische republiek Congo'],
			'CF' => ['code' => 'CF', 'label_en-us' => 'Central African Republic', 'label_nl-nl' => 'Centraal-Afrikaanse Republiek'],
			'CG' => ['code' => 'CG', 'label_en-us' => 'Congo', 'label_nl-nl' => 'Congo'],
			'CH' => ['code' => 'CH', 'label_en-us' => 'Switzerland', 'label_nl-nl' => 'Zwitserland'],
			'CI' => ['code' => 'CI', 'label_en-us' => 'Côte d\'Ivoire', 'label_nl-nl' => 'Ivoorkust'],
			'CK' => ['code' => 'CK', 'label_en-us' => 'Cook Islands', 'label_nl-nl' => 'Cookeilanden'],
			'CL' => ['code' => 'CL', 'label_en-us' => 'Chile', 'label_nl-nl' => 'Chili'],
			'CM' => ['code' => 'CM', 'label_en-us' => 'Cameroon', 'label_nl-nl' => 'Kameroen'],
			'CN' => ['code' => 'CN', 'label_en-us' => 'China', 'label_nl-nl' => 'China'],
			'CO' => ['code' => 'CO', 'label_en-us' => 'Colombia', 'label_nl-nl' => 'Colombia'],
			'CR' => ['code' => 'CR', 'label_en-us' => 'Costa Rica', 'label_nl-nl' => 'Costa Rica'],
			'CU' => ['code' => 'CU', 'label_en-us' => 'Cuba', 'label_nl-nl' => 'Cuba'],
			'CV' => ['code' => 'CV', 'label_en-us' => 'Cabo Verde', 'label_nl-nl' => 'Kaapverdië'],
			'CW' => ['code' => 'CW', 'label_en-us' => 'Curaçao', 'label_nl-nl' => 'Curaçao'],
			'CX' => ['code' => 'CX', 'label_en-us' => 'Christmas Island', 'label_nl-nl' => 'Christmaseiland'],
			'CY' => ['code' => 'CY', 'label_en-us' => 'Cyprus', 'label_nl-nl' => 'Cyprus'],
			'CZ' => ['code' => 'CZ', 'label_en-us' => 'Czechia', 'label_nl-nl' => 'Tsjechië'],
			'DE' => ['code' => 'DE', 'label_en-us' => 'Germany', 'label_nl-nl' => 'Duitsland'],
			'DJ' => ['code' => 'DJ', 'label_en-us' => 'Djibouti', 'label_nl-nl' => 'Djibouti'],
			'DK' => ['code' => 'DK', 'label_en-us' => 'Denmark', 'label_nl-nl' => 'Denemarken'],
			'DM' => ['code' => 'DM', 'label_en-us' => 'Dominica', 'label_nl-nl' => 'Dominica'],
			'DO' => ['code' => 'DO', 'label_en-us' => 'Dominican Republic', 'label_nl-nl' => 'Dominicaanse Republiek'],
			'DZ' => ['code' => 'DZ', 'label_en-us' => 'Algeria', 'label_nl-nl' => 'Algerije'],
			'EC' => ['code' => 'EC', 'label_en-us' => 'Ecuador', 'label_nl-nl' => 'Ecuador'],
			'EE' => ['code' => 'EE', 'label_en-us' => 'Estonia', 'label_nl-nl' => 'Estland'],
			'EG' => ['code' => 'EG', 'label_en-us' => 'Egypt', 'label_nl-nl' => 'Egypte'],
			'EH' => ['code' => 'EH', 'label_en-us' => 'Western Sahara', 'label_nl-nl' => 'Westelijke Sahara'],
			'ER' => ['code' => 'ER', 'label_en-us' => 'Eritrea', 'label_nl-nl' => 'Eritrea'],
			'ES' => ['code' => 'ES', 'label_en-us' => 'Spain', 'label_nl-nl' => 'Spanje'],
			'ET' => ['code' => 'ET', 'label_en-us' => 'Ethiopia', 'label_nl-nl' => 'Ethiopië'],
			'FI' => ['code' => 'FI', 'label_en-us' => 'Finland', 'label_nl-nl' => 'Finland'],
			'FJ' => ['code' => 'FJ', 'label_en-us' => 'Fiji', 'label_nl-nl' => 'Fiji'],
			'FK' => ['code' => 'FK', 'label_en-us' => 'Falkland Islands (Malvinas)', 'label_nl-nl' => 'Falklandeilanden'],
			'FM' => ['code' => 'FM', 'label_en-us' => 'Micronesia (Federated States of)', 'label_nl-nl' => 'Micronesië'],
			'FO' => ['code' => 'FO', 'label_en-us' => 'Faroe Islands', 'label_nl-nl' => 'Faeröer'],
			'FR' => ['code' => 'FR', 'label_en-us' => 'France', 'label_nl-nl' => 'Frankrijk'],
			'GA' => ['code' => 'GA', 'label_en-us' => 'Gabon', 'label_nl-nl' => 'Gabon'],
			'GB' => ['code' => 'GB', 'label_en-us' => 'United Kingdom of Great Britain and Northern Ireland', 'label_nl-nl' => 'Verenigd Koninkrijk'],
			'GD' => ['code' => 'GD', 'label_en-us' => 'Grenada', 'label_nl-nl' => 'Grenada'],
			'GE' => ['code' => 'GE', 'label_en-us' => 'Georgia', 'label_nl-nl' => 'Georgië'],
			'GF' => ['code' => 'GF', 'label_en-us' => 'French Guiana', 'label_nl-nl' => 'Frans-Guyana'],
			'GG' => ['code' => 'GG', 'label_en-us' => 'Guernsey', 'label_nl-nl' => 'Guernsey'],
			'GH' => ['code' => 'GH', 'label_en-us' => 'Ghana', 'label_nl-nl' => 'Ghana'],
			'GI' => ['code' => 'GI', 'label_en-us' => 'Gibraltar', 'label_nl-nl' => 'Gibraltar'],
			'GL' => ['code' => 'GL', 'label_en-us' => 'Greenland', 'label_nl-nl' => 'Groenland'],
			'GM' => ['code' => 'GM', 'label_en-us' => 'Gambia', 'label_nl-nl' => 'Gambia'],
			'GN' => ['code' => 'GN', 'label_en-us' => 'Guinea', 'label_nl-nl' => 'Guinee'],
			'GP' => ['code' => 'GP', 'label_en-us' => 'Guadeloupe', 'label_nl-nl' => 'Guadeloupe'],
			'GQ' => ['code' => 'GQ', 'label_en-us' => 'Equatorial Guinea', 'label_nl-nl' => 'Equatoriaal-Guinea'],
			'GR' => ['code' => 'GR', 'label_en-us' => 'Greece', 'label_nl-nl' => 'Griekenland'],
			'GS' => ['code' => 'GS', 'label_en-us' => 'South Georgia and the South Sandwich Islands', 'label_nl-nl' => 'Zuid-Georgia en de Zuidelijke Sandwicheilanden'],
			'GT' => ['code' => 'GT', 'label_en-us' => 'Guatemala', 'label_nl-nl' => 'Guatemala'],
			'GU' => ['code' => 'GU', 'label_en-us' => 'Guam', 'label_nl-nl' => 'Guam'],
			'GW' => ['code' => 'GW', 'label_en-us' => 'Guinea-Bissau', 'label_nl-nl' => 'Guinee-Bissau'],
			'GY' => ['code' => 'GY', 'label_en-us' => 'Guyana', 'label_nl-nl' => 'Guyana'],
			'HK' => ['code' => 'HK', 'label_en-us' => 'Hong Kong', 'label_nl-nl' => 'Hongkong'],
			'HM' => ['code' => 'HM', 'label_en-us' => 'Heard Island and McDonald Islands', 'label_nl-nl' => 'Heard en McDonaldeilanden'],
			'HN' => ['code' => 'HN', 'label_en-us' => 'Honduras', 'label_nl-nl' => 'Honduras'],
			'HR' => ['code' => 'HR', 'label_en-us' => 'Croatia', 'label_nl-nl' => 'Kroatië'],
			'HT' => ['code' => 'HT', 'label_en-us' => 'Haiti', 'label_nl-nl' => 'Haïti'],
			'HU' => ['code' => 'HU', 'label_en-us' => 'Hungary', 'label_nl-nl' => 'Hongarije'],
			'ID' => ['code' => 'ID', 'label_en-us' => 'Indonesia', 'label_nl-nl' => 'Indonesië'],
			'IE' => ['code' => 'IE', 'label_en-us' => 'Ireland', 'label_nl-nl' => 'Ierland'],
			'IL' => ['code' => 'IL', 'label_en-us' => 'Israel', 'label_nl-nl' => 'Israël'],
			'IM' => ['code' => 'IM', 'label_en-us' => 'Isle of Man', 'label_nl-nl' => 'Man'],
			'IN' => ['code' => 'IN', 'label_en-us' => 'India', 'label_nl-nl' => 'India'],
			'IO' => ['code' => 'IO', 'label_en-us' => 'British Indian Ocean Territory', 'label_nl-nl' => 'Brits Indische Oceaanterritorium'],
			'IQ' => ['code' => 'IQ', 'label_en-us' => 'Iraq', 'label_nl-nl' => 'Irak'],
			'IR' => ['code' => 'IR', 'label_en-us' => 'Iran (Islamic Republic of)', 'label_nl-nl' => 'Iran'],
			'IS' => ['code' => 'IS', 'label_en-us' => 'Iceland', 'label_nl-nl' => 'IJsland'],
			'IT' => ['code' => 'IT', 'label_en-us' => 'Italy', 'label_nl-nl' => 'Italië'],
			'JE' => ['code' => 'JE', 'label_en-us' => 'Jersey', 'label_nl-nl' => 'Jersey'],
			'JM' => ['code' => 'JM', 'label_en-us' => 'Jamaica', 'label_nl-nl' => 'Jamaica'],
			'JO' => ['code' => 'JO', 'label_en-us' => 'Jordan', 'label_nl-nl' => 'Jordanië'],
			'JP' => ['code' => 'JP', 'label_en-us' => 'Japan', 'label_nl-nl' => 'Japan'],
			'KE' => ['code' => 'KE', 'label_en-us' => 'Kenya', 'label_nl-nl' => 'Kenia'],
			'KG' => ['code' => 'KG', 'label_en-us' => 'Kyrgyzstan', 'label_nl-nl' => 'Kirgizië'],
			'KH' => ['code' => 'KH', 'label_en-us' => 'Cambodia', 'label_nl-nl' => 'Cambodja'],
			'KI' => ['code' => 'KI', 'label_en-us' => 'Kiribati', 'label_nl-nl' => 'Kiribati'],
			'KM' => ['code' => 'KM', 'label_en-us' => 'Comoros', 'label_nl-nl' => 'Comoren'],
			'KN' => ['code' => 'KN', 'label_en-us' => 'Saint Kitts and Nevis', 'label_nl-nl' => 'Saint Kitts en Nevis'],
			'KP' => ['code' => 'KP', 'label_en-us' => 'Korea (Democratic People\'s Republic of)', 'label_nl-nl' => 'Noord-Korea'],
			'KR' => ['code' => 'KR', 'label_en-us' => 'Korea, Republic of', 'label_nl-nl' => 'Zuid-Korea'],
			'KW' => ['code' => 'KW', 'label_en-us' => 'Kuwait', 'label_nl-nl' => 'Koeweit'],
			'KY' => ['code' => 'KY', 'label_en-us' => 'Cayman Islands', 'label_nl-nl' => 'Kaaimaneilanden'],
			'KZ' => ['code' => 'KZ', 'label_en-us' => 'Kazakhstan', 'label_nl-nl' => 'Kazachstan'],
			'LA' => ['code' => 'LA', 'label_en-us' => 'Lao People\'s Democratic Republic', 'label_nl-nl' => 'Laos'],
			'LB' => ['code' => 'LB', 'label_en-us' => 'Lebanon', 'label_nl-nl' => 'Libanon'],
			'LC' => ['code' => 'LC', 'label_en-us' => 'Saint Lucia', 'label_nl-nl' => 'Saint Lucia'],
			'LI' => ['code' => 'LI', 'label_en-us' => 'Liechtenstein', 'label_nl-nl' => 'Liechtenstein'],
			'LK' => ['code' => 'LK', 'label_en-us' => 'Sri Lanka', 'label_nl-nl' => 'Sri Lanka'],
			'LR' => ['code' => 'LR', 'label_en-us' => 'Liberia', 'label_nl-nl' => 'Liberia'],
			'LS' => ['code' => 'LS', 'label_en-us' => 'Lesotho', 'label_nl-nl' => 'Lesotho'],
			'LT' => ['code' => 'LT', 'label_en-us' => 'Lithuania', 'label_nl-nl' => 'Litouwen'],
			'LU' => ['code' => 'LU', 'label_en-us' => 'Luxembourg', 'label_nl-nl' => 'Luxemburg'],
			'LV' => ['code' => 'LV', 'label_en-us' => 'Latvia', 'label_nl-nl' => 'Letland'],
			'LY' => ['code' => 'LY', 'label_en-us' => 'Libya', 'label_nl-nl' => 'Libië'],
			'MA' => ['code' => 'MA', 'label_en-us' => 'Morocco', 'label_nl-nl' => 'Marokko'],
			'MC' => ['code' => 'MC', 'label_en-us' => 'Monaco', 'label_nl-nl' => 'Monaco'],
			'MD' => ['code' => 'MD', 'label_en-us' => 'Moldova, Republic of', 'label_nl-nl' => 'Moldavië'],
			'ME' => ['code' => 'ME', 'label_en-us' => 'Montenegro', 'label_nl-nl' => 'Montenegro'],
			'MF' => ['code' => 'MF', 'label_en-us' => 'Saint Martin (French part)', 'label_nl-nl' => 'Sint Maarten (Frans deel)'],
			'MG' => ['code' => 'MG', 'label_en-us' => 'Madagascar', 'label_nl-nl' => 'Madagaskar'],
			'MH' => ['code' => 'MH', 'label_en-us' => 'Marshall Islands', 'label_nl-nl' => 'Marshalleilanden'],
			'MK' => ['code' => 'MK', 'label_en-us' => 'North Macedonia', 'label_nl-nl' => 'Noord-Macedonië'],
			'ML' => ['code' => 'ML', 'label_en-us' => 'Mali', 'label_nl-nl' => 'Mali'],
			'MM' => ['code' => 'MM', 'label_en-us' => 'Myanmar', 'label_nl-nl' => 'Myanmar'],
			'MN' => ['code' => 'MN', 'label_en-us' => 'Mongolia', 'label_nl-nl' => 'Mongolië'],
			'MO' => ['code' => 'MO', 'label_en-us' => 'Macao', 'label_nl-nl' => 'Macau'],
			'MP' => ['code' => 'MP', 'label_en-us' => 'Northern Mariana Islands', 'label_nl-nl' => 'Noordelijke Marianen'],
			'MQ' => ['code' => 'MQ', 'label_en-us' => 'Martinique', 'label_nl-nl' => 'Martinique'],
			'MR' => ['code' => 'MR', 'label_en-us' => 'Mauritania', 'label_nl-nl' => 'Mauritanië'],
			'MS' => ['code' => 'MS', 'label_en-us' => 'Montserrat', 'label_nl-nl' => 'Montserrat'],
			'MT' => ['code' => 'MT', 'label_en-us' => 'Malta', 'label_nl-nl' => 'Malta'],
			'MU' => ['code' => 'MU', 'label_en-us' => 'Mauritius', 'label_nl-nl' => 'Mauritius'],
			'MV' => ['code' => 'MV', 'label_en-us' => 'Maldives', 'label_nl-nl' => 'Malediven'],
			'MW' => ['code' => 'MW', 'label_en-us' => 'Malawi', 'label_nl-nl' => 'Malawi'],
			'MX' => ['code' => 'MX', 'label_en-us' => 'Mexico', 'label_nl-nl' => 'Mexico'],
			'MY' => ['code' => 'MY', 'label_en-us' => 'Malaysia', 'label_nl-nl' => 'Maleisië'],
			'MZ' => ['code' => 'MZ', 'label_en-us' => 'Mozambique', 'label_nl-nl' => 'Mozambique'],
			'NA' => ['code' => 'NA', 'label_en-us' => 'Namibia', 'label_nl-nl' => 'Namibië'],
			'NC' => ['code' => 'NC', 'label_en-us' => 'New Caledonia', 'label_nl-nl' => 'Nieuw-Caledonië'],
			'NE' => ['code' => 'NE', 'label_en-us' => 'Niger', 'label_nl-nl' => 'Niger'],
			'NF' => ['code' => 'NF', 'label_en-us' => 'Norfolk Island', 'label_nl-nl' => 'Norfolk'],
			'NG' => ['code' => 'NG', 'label_en-us' => 'Nigeria', 'label_nl-nl' => 'Nigeria'],
			'NI' => ['code' => 'NI', 'label_en-us' => 'Nicaragua', 'label_nl-nl' => 'Nicaragua'],
			'NL' => ['code' => 'NL', 'label_en-us' => 'Netherlands', 'label_nl-nl' => 'Nederland'],
			'NO' => ['code' => 'NO', 'label_en-us' => 'Norway', 'label_nl-nl' => 'Noorwegen'],
			'NP' => ['code' => 'NP', 'label_en-us' => 'Nepal', 'label_nl-nl' => 'Nepal'],
			'NR' => ['code' => 'NR', 'label_en-us' => 'Nauru', 'label_nl-nl' => 'Nauru'],
			'NU' => ['code' => 'NU', 'label_en-us' => 'Niue', 'label_nl-nl' => 'Niue'],
			'NZ' => ['code' => 'NZ', 'label_en-us' => 'New Zealand', 'label_nl-nl' => 'Nieuw-Zeeland'],
			'OM' => ['code' => 'OM', 'label_en-us' => 'Oman', 'label_nl-nl' => 'Oman'],
			'PA' => ['code' => 'PA', 'label_en-us' => 'Panama', 'label_nl-nl' => 'Panama'],
			'PE' => ['code' => 'PE', 'label_en-us' => 'Peru', 'label_nl-nl' => 'Peru'],
			'PF' => ['code' => 'PF', 'label_en-us' => 'French Polynesia', 'label_nl-nl' => 'Frans-Polynesië'],
			'PG' => ['code' => 'PG', 'label_en-us' => 'Papua New Guinea', 'label_nl-nl' => 'Papoea-Nieuw-Guinea'],
			'PH' => ['code' => 'PH', 'label_en-us' => 'Philippines', 'label_nl-nl' => 'Filipijnen'],
			'PK' => ['code' => 'PK', 'label_en-us' => 'Pakistan', 'label_nl-nl' => 'Pakistan'],
			'PL' => ['code' => 'PL', 'label_en-us' => 'Poland', 'label_nl-nl' => 'Polen'],
			'PM' => ['code' => 'PM', 'label_en-us' => 'Saint Pierre and Miquelon', 'label_nl-nl' => 'Saint-Pierre en Miquelon'],
			'PN' => ['code' => 'PN', 'label_en-us' => 'Pitcairn', 'label_nl-nl' => 'Pitcairn'],
			'PR' => ['code' => 'PR', 'label_en-us' => 'Puerto Rico', 'label_nl-nl' => 'Puerto Rico'],
			'PS' => ['code' => 'PS', 'label_en-us' => 'Palestine, State of', 'label_nl-nl' => 'Palestina'],
			'PT' => ['code' => 'PT', 'label_en-us' => 'Portugal', 'label_nl-nl' => 'Portugal'],
			'PW' => ['code' => 'PW', 'label_en-us' => 'Palau', 'label_nl-nl' => 'Palau'],
			'PY' => ['code' => 'PY', 'label_en-us' => 'Paraguay', 'label_nl-nl' => 'Paraguay'],
			'QA' => ['code' => 'QA', 'label_en-us' => 'Qatar', 'label_nl-nl' => 'Qatar'],
			'RE' => ['code' => 'RE', 'label_en-us' => 'Réunion', 'label_nl-nl' => 'Réunion'],
			'RO' => ['code' => 'RO', 'label_en-us' => 'Romania', 'label_nl-nl' => 'Roemenië'],
			'RS' => ['code' => 'RS', 'label_en-us' => 'Serbia', 'label_nl-nl' => 'Servië'],
			'RU' => ['code' => 'RU', 'label_en-us' => 'Russian Federation', 'label_nl-nl' => 'Rusland'],
			'RW' => ['code' => 'RW', 'label_en-us' => 'Rwanda', 'label_nl-nl' => 'Rwanda'],
			'SA' => ['code' => 'SA', 'label_en-us' => 'Saudi Arabia', 'label_nl-nl' => 'Saoedi-Arabië'],
			'SB' => ['code' => 'SB', 'label_en-us' => 'Solomon Islands', 'label_nl-nl' => 'Salomonseilanden'],
			'SC' => ['code' => 'SC', 'label_en-us' => 'Seychelles', 'label_nl-nl' => 'Seychellen'],
			'SD' => ['code' => 'SD', 'label_en-us' => 'Sudan', 'label_nl-nl' => 'Soedan'],
			'SE' => ['code' => 'SE', 'label_en-us' => 'Sweden', 'label_nl-nl' => 'Zweden'],
			'SG' => ['code' => 'SG', 'label_en-us' => 'Singapore', 'label_nl-nl' => 'Singapore'],
			'SH' => ['code' => 'SH', 'label_en-us' => 'Saint Helena, Ascension and Tristan da Cunha', 'label_nl-nl' => 'Sint-Helena, Ascension en Tristan da Cunha'],
			'SI' => ['code' => 'SI', 'label_en-us' => 'Slovenia', 'label_nl-nl' => 'Slovenië'],
			'SJ' => ['code' => 'SJ', 'label_en-us' => 'Svalbard and Jan Mayen', 'label_nl-nl' => 'Spitsbergen en Jan Mayen'],
			'SK' => ['code' => 'SK', 'label_en-us' => 'Slovakia', 'label_nl-nl' => 'Slowakije'],
			'SL' => ['code' => 'SL', 'label_en-us' => 'Sierra Leone', 'label_nl-nl' => 'Sierra Leone'],
			'SM' => ['code' => 'SM', 'label_en-us' => 'San Marino', 'label_nl-nl' => 'San Marino'],
			'SN' => ['code' => 'SN', 'label_en-us' => 'Senegal', 'label_nl-nl' => 'Senegal'],
			'SO' => ['code' => 'SO', 'label_en-us' => 'Somalia', 'label_nl-nl' => 'Somalië'],
			'SR' => ['code' => 'SR', 'label_en-us' => 'Suriname', 'label_nl-nl' => 'Suriname'],
			'SS' => ['code' => 'SS', 'label_en-us' => 'South Sudan', 'label_nl-nl' => 'Zuid-Soedan'],
			'ST' => ['code' => 'ST', 'label_en-us' => 'Sao Tome and Principe', 'label_nl-nl' => 'Sao Tomé en Principe'],
			'SV' => ['code' => 'SV', 'label_en-us' => 'El Salvador', 'label_nl-nl' => 'El Salvador'],
			'SX' => ['code' => 'SX', 'label_en-us' => 'Sint Maarten (Dutch part)', 'label_nl-nl' => 'Sint Maarten'],
			'SY' => ['code' => 'SY', 'label_en-us' => 'Syrian Arab Republic', 'label_nl-nl' => 'Syrië'],
			'SZ' => ['code' => 'SZ', 'label_en-us' => 'Eswatini', 'label_nl-nl' => 'Eswatini'],
			'TC' => ['code' => 'TC', 'label_en-us' => 'Turks and Caicos Islands', 'label_nl-nl' => 'Turks- en Caicoseilanden'],
			'TD' => ['code' => 'TD', 'label_en-us' => 'Chad', 'label_nl-nl' => 'Tsjaad'],
			'TF' => ['code' => 'TF', 'label_en-us' => 'French Southern Territories', 'label_nl-nl' => 'Franse Zuidelijke Gebieden'],
			'TG' => ['code' => 'TG', 'label_en-us' => 'Togo', 'label_nl-nl' => 'Togo'],
			'TH' => ['code' => 'TH', 'label_en-us' => 'Thailand', 'label_nl-nl' => 'Thailand'],
			'TJ' => ['code' => 'TJ', 'label_en-us' => 'Tajikistan', 'label_nl-nl' => 'Tadzjikistan'],
			'TK' => ['code' => 'TK', 'label_en-us' => 'Tokelau', 'label_nl-nl' => 'Tokelau'],
			'TL' => ['code' => 'TL', 'label_en-us' => 'Timor-Leste', 'label_nl-nl' => 'Oost-Timor'],
			'TM' => ['code' => 'TM', 'label_en-us' => 'Turkmenistan', 'label_nl-nl' => 'Turkmenistan'],
			'TN' => ['code' => 'TN', 'label_en-us' => 'Tunisia', 'label_nl-nl' => 'Tunesië'],
			'TO' => ['code' => 'TO', 'label_en-us' => 'Tonga', 'label_nl-nl' => 'Tonga'],
			'TR' => ['code' => 'TR', 'label_en-us' => 'Turkey', 'label_nl-nl' => 'Turkije'],
			'TT' => ['code' => 'TT', 'label_en-us' => 'Trinidad and Tobago', 'label_nl-nl' => 'Trinidad en Tobago'],
			'TV' => ['code' => 'TV', 'label_en-us' => 'Tuvalu', 'label_nl-nl' => 'Tuvalu'],
			'TW' => ['code' => 'TW', 'label_en-us' => 'Taiwan', 'label_nl-nl' => 'Taiwan'],
			'TZ' => ['code' => 'TZ', 'label_en-us' => 'Tanzania, United Republic of', 'label_nl-nl' => 'Tanzania'],
			'UA' => ['code' => 'UA', 'label_en-us' => 'Ukraine', 'label_nl-nl' => 'Oekraïne'],
			'UG' => ['code' => 'UG', 'label_en-us' => 'Uganda', 'label_nl-nl' => 'Oeganda'],
			'UM' => ['code' => 'UM', 'label_en-us' => 'United States Minor Outlying Islands', 'label_nl-nl' => 'Amerikaanse Kleinere Afgelegen Eilanden'],
			'US' => ['code' => 'US', 'label_en-us' => 'United States of America', 'label_nl-nl' => 'Verenigde Staten'],
			'UY' => ['code' => 'UY', 'label_en-us' => 'Uruguay', 'label_nl-nl' => 'Uruguay'],
			'UZ' => ['code' => 'UZ', 'label_en-us' => 'Uzbekistan', 'label_nl-nl' => 'Oezbekistan'],
			'VA' => ['code' => 'VA', 'label_en-us' => 'Holy See', 'label_nl-nl' => 'Vaticaanstad'],
			'VC' => ['code' => 'VC', 'label_en-us' => 'Saint Vincent and the Grenadines', 'label_nl-nl' => 'Saint Vincent en de Grenadines'],
			'VE' => ['code' => 'VE', 'label_en-us' => 'Venezuela (Bolivarian Republic of)', 'label_nl-nl' => 'Venezuela'],
			'VG' => ['code' => 'VG', 'label_en-us' => 'Virgin Islands (British)', 'label_nl-nl' => 'Britse Maagdeneilanden'],
			'VI' => ['code' => 'VI', 'label_en-us' => 'Virgin Islands (U.S.)', 'label_nl-nl' => 'Amerikaanse Maagdeneilanden'],
			'VN' => ['code' => 'VN', 'label_en-us' => 'Viet Nam', 'label_nl-nl' => 'Vietnam'],
			'VU' => ['code' => 'VU', 'label_en-us' => 'Vanuatu', 'label_nl-nl' => 'Vanuatu'],
			'WF' => ['code' => 'WF', 'label_en-us' => 'Wallis and Futuna', 'label_nl-nl' => 'Wallis en Futuna'],
			'WS' => ['code' => 'WS', 'label_en-us' => 'Samoa', 'label_nl-nl' => 'Samoa'],
			'YE' => ['code' => 'YE', 'label_en-us' => 'Yemen', 'label_nl-nl' => 'Jemen'],
			'YT' => ['code' => 'YT', 'label_en-us' => 'Mayotte', 'label_nl-nl' => 'Mayotte'],
			'ZA' => ['code' => 'ZA', 'label_en-us' => 'South Africa', 'label_nl-nl' => 'Zuid-Afrika'],
			'ZM' => ['code' => 'ZM', 'label_en-us' => 'Zambia', 'label_nl-nl' => 'Zambia'],
		];

		protected static $aCountryPhones = [
			['label' => 'AF (+93)', 'value' => 'AF:93'],
			['label' => 'AL (+355)', 'value' => 'AL:355'],
			['label' => 'DZ (+213)', 'value' => 'DZ:213'],
			['label' => 'AS (+1-684)', 'value' => 'AS:1684'],
			['label' => 'AD (+376)', 'value' => 'AD:376'],
			['label' => 'AO (+244)', 'value' => 'AO:244'],
			['label' => 'AI (+1-264)', 'value' => 'AI:1264'],
			['label' => 'AQ (+672)', 'value' => 'AQ:672'],
			['label' => 'AG (+1-268)', 'value' => 'AG:1268'],
			['label' => 'AR (+54)', 'value' => 'AR:54'],
			['label' => 'AM (+374)', 'value' => 'AM:374'],
			['label' => 'AW (+297)', 'value' => 'AW:297'],
			['label' => 'AU (+61)', 'value' => 'AU:61'],
			['label' => 'AT (+43)', 'value' => 'AT:43'],
			['label' => 'AZ (+994)', 'value' => 'AZ:994'],
			['label' => 'BS (+1-242)', 'value' => 'BS:1242'],
			['label' => 'BH (+973)', 'value' => 'BH:973'],
			['label' => 'BD (+880)', 'value' => 'BD:880'],
			['label' => 'BB (+1-246)', 'value' => 'BB:1246'],
			['label' => 'BY (+375)', 'value' => 'BY:375'],
			['label' => 'BE (+32)', 'value' => 'BE:32'],
			['label' => 'BZ (+501)', 'value' => 'BZ:501'],
			['label' => 'BJ (+229)', 'value' => 'BJ:229'],
			['label' => 'BM (+1-441)', 'value' => 'BM:1441'],
			['label' => 'BT (+975)', 'value' => 'BT:975'],
			['label' => 'BO (+591)', 'value' => 'BO:591'],
			['label' => 'BA (+387)', 'value' => 'BA:387'],
			['label' => 'BW (+267)', 'value' => 'BW:267'],
			['label' => 'BR (+55)', 'value' => 'BR:55'],
			['label' => 'IO (+246)', 'value' => 'IO:246'],
			['label' => 'VG (+1-284)', 'value' => 'VG:1284'],
			['label' => 'BN (+673)', 'value' => 'BN:673'],
			['label' => 'BG (+359)', 'value' => 'BG:359'],
			['label' => 'BF (+226)', 'value' => 'BF:226'],
			['label' => 'BI (+257)', 'value' => 'BI:257'],
			['label' => 'KH (+855)', 'value' => 'KH:855'],
			['label' => 'CM (+237)', 'value' => 'CM:237'],
			['label' => 'CA (+1)', 'value' => 'CA:1'],
			['label' => 'CV (+238)', 'value' => 'CV:238'],
			['label' => 'KY (+1-345)', 'value' => 'KY:1345'],
			['label' => 'CF (+236)', 'value' => 'CF:236'],
			['label' => 'TD (+235)', 'value' => 'TD:235'],
			['label' => 'CL (+56)', 'value' => 'CL:56'],
			['label' => 'CN (+86)', 'value' => 'CN:86'],
			['label' => 'CX (+61)', 'value' => 'CX:61'],
			['label' => 'CC (+61)', 'value' => 'CC:61'],
			['label' => 'CO (+57)', 'value' => 'CO:57'],
			['label' => 'KM (+269)', 'value' => 'KM:269'],
			['label' => 'CK (+682)', 'value' => 'CK:682'],
			['label' => 'CR (+506)', 'value' => 'CR:506'],
			['label' => 'HR (+385)', 'value' => 'HR:385'],
			['label' => 'CU (+53)', 'value' => 'CU:53'],
			['label' => 'CW (+599)', 'value' => 'CW:599'],
			['label' => 'CY (+357)', 'value' => 'CY:357'],
			['label' => 'CZ (+420)', 'value' => 'CZ:420'],
			['label' => 'CD (+243)', 'value' => 'CD:243'],
			['label' => 'DK (+45)', 'value' => 'DK:45'],
			['label' => 'DJ (+253)', 'value' => 'DJ:253'],
			['label' => 'DM (+1-767)', 'value' => 'DM:1767'],
			['label' => 'DO (+1-809)', 'value' => 'DO:1809'],
			['label' => 'DO (+1-829)', 'value' => 'DO:1829'],
			['label' => 'DO (+1-849)', 'value' => 'DO:1839'],
			['label' => 'TL (+670)', 'value' => 'TL:670'],
			['label' => 'EC (+593)', 'value' => 'EC:593'],
			['label' => 'EG (+20)', 'value' => 'EG:20'],
			['label' => 'SV (+503)', 'value' => 'SV:503'],
			['label' => 'GQ (+240)', 'value' => 'GQ:240'],
			['label' => 'ER (+291)', 'value' => 'ER:291'],
			['label' => 'EE (+372)', 'value' => 'EE:372'],
			['label' => 'ET (+251)', 'value' => 'ET:251'],
			['label' => 'FK (+500)', 'value' => 'FK:500'],
			['label' => 'FO (+298)', 'value' => 'FO:298'],
			['label' => 'FJ (+679)', 'value' => 'FJ:679'],
			['label' => 'FI (+358)', 'value' => 'FI:358'],
			['label' => 'FR (+33)', 'value' => 'FR:33'],
			['label' => 'PF (+689)', 'value' => 'PF:689'],
			['label' => 'GA (+241)', 'value' => 'GA:241'],
			['label' => 'GM (+220)', 'value' => 'GM:220'],
			['label' => 'GE (+995)', 'value' => 'GE:995'],
			['label' => 'DE (+49)', 'value' => 'DE:49'],
			['label' => 'GH (+233)', 'value' => 'GH:233'],
			['label' => 'GI (+350)', 'value' => 'GI:350'],
			['label' => 'GR (+30)', 'value' => 'GR:30'],
			['label' => 'GL (+299)', 'value' => 'GL:299'],
			['label' => 'GD (+1-473)', 'value' => 'GD:1473'],
			['label' => 'GU (+1-671)', 'value' => 'GU:1671'],
			['label' => 'GT (+502)', 'value' => 'GT:502'],
			['label' => 'GG (+44-1481)', 'value' => 'GG:441481'],
			['label' => 'GN (+224)', 'value' => 'GN:224'],
			['label' => 'GW (+245)', 'value' => 'GW:245'],
			['label' => 'GY (+592)', 'value' => 'GY:592'],
			['label' => 'HT (+509)', 'value' => 'HT:509'],
			['label' => 'HN (+504)', 'value' => 'HN:504'],
			['label' => 'HK (+852)', 'value' => 'HK:852'],
			['label' => 'HU (+36)', 'value' => 'HU:36'],
			['label' => 'IS (+354)', 'value' => 'IS:354'],
			['label' => 'IN (+91)', 'value' => 'IN:91'],
			['label' => 'ID (+62)', 'value' => 'ID:62'],
			['label' => 'IR (+98)', 'value' => 'IR:98'],
			['label' => 'IQ (+964)', 'value' => 'IQ:964'],
			['label' => 'IE (+353)', 'value' => 'IE:353'],
			['label' => 'IM (+44-1624)', 'value' => 'IM:441624'],
			['label' => 'IL (+972)', 'value' => 'IL:972'],
			['label' => 'IT (+39)', 'value' => 'IT:39'],
			['label' => 'CI (+225)', 'value' => 'CI:225'],
			['label' => 'JM (+1-876)', 'value' => 'JM:1876'],
			['label' => 'JP (+81)', 'value' => 'JP:81'],
			['label' => 'JE (+44-1534)', 'value' => 'JE:441534'],
			['label' => 'JO (+962)', 'value' => 'JO:962'],
			['label' => 'KZ (+7)', 'value' => 'KZ:7'],
			['label' => 'KE (+254)', 'value' => 'KE:254'],
			['label' => 'KI (+686)', 'value' => 'KI:686'],
			['label' => 'XK (+383)', 'value' => 'XK:383'],
			['label' => 'KW (+965)', 'value' => 'KW:965'],
			['label' => 'KG (+996)', 'value' => 'KG:996'],
			['label' => 'LA (+856)', 'value' => 'LA:856'],
			['label' => 'LV (+371)', 'value' => 'LV:371'],
			['label' => 'LB (+961)', 'value' => 'LB:961'],
			['label' => 'LS (+266)', 'value' => 'LS:266'],
			['label' => 'LR (+231)', 'value' => 'LR:231'],
			['label' => 'LY (+218)', 'value' => 'LY:218'],
			['label' => 'LI (+423)', 'value' => 'LI:423'],
			['label' => 'LT (+370)', 'value' => 'LT:370'],
			['label' => 'LU (+352)', 'value' => 'LU:352'],
			['label' => 'MO (+853)', 'value' => 'MO:853'],
			['label' => 'MK (+389)', 'value' => 'MK:389'],
			['label' => 'MG (+261)', 'value' => 'MG:261'],
			['label' => 'MW (+265)', 'value' => 'MW:265'],
			['label' => 'MY (+60)', 'value' => 'MY:60'],
			['label' => 'MV (+960)', 'value' => 'MV:960'],
			['label' => 'ML (+223)', 'value' => 'ML:223'],
			['label' => 'MT (+356)', 'value' => 'MT:356'],
			['label' => 'MH (+692)', 'value' => 'MH:692'],
			['label' => 'MR (+222)', 'value' => 'MR:222'],
			['label' => 'MU (+230)', 'value' => 'MU:230'],
			['label' => 'YT (+262)', 'value' => 'YT:262'],
			['label' => 'MX (+52)', 'value' => 'MX:52'],
			['label' => 'FM (+691)', 'value' => 'FM:691'],
			['label' => 'MD (+373)', 'value' => 'MD:373'],
			['label' => 'MC (+377)', 'value' => 'MC:377'],
			['label' => 'MN (+976)', 'value' => 'MN:976'],
			['label' => 'ME (+382)', 'value' => 'ME:382'],
			['label' => 'MS (+1-664)', 'value' => 'MS:1664'],
			['label' => 'MA (+212)', 'value' => 'MA:212'],
			['label' => 'MZ (+258)', 'value' => 'MZ:258'],
			['label' => 'MM (+95)', 'value' => 'MM:95'],
			['label' => 'NA (+264)', 'value' => 'NA:264'],
			['label' => 'NR (+674)', 'value' => 'NR:674'],
			['label' => 'NP (+977)', 'value' => 'NP:977'],
			['label' => 'NL (+31)', 'value' => 'NL:31'],
			['label' => 'AN (+599)', 'value' => 'AN:599'],
			['label' => 'NC (+687)', 'value' => 'NC:687'],
			['label' => 'NZ (+64)', 'value' => 'NZ:64'],
			['label' => 'NI (+505)', 'value' => 'NI:505'],
			['label' => 'NE (+227)', 'value' => 'NE:227'],
			['label' => 'NG (+234)', 'value' => 'NG:234'],
			['label' => 'NU (+683)', 'value' => 'NU:683'],
			['label' => 'KP (+850)', 'value' => 'KP:850'],
			['label' => 'MP (+1-670)', 'value' => 'MP:1670'],
			['label' => 'NO (+47)', 'value' => 'NO:47'],
			['label' => 'OM (+968)', 'value' => 'OM:968'],
			['label' => 'PK (+92)', 'value' => 'PK:92'],
			['label' => 'PW (+680)', 'value' => 'PW:680'],
			['label' => 'PS (+970)', 'value' => 'PS:970'],
			['label' => 'PA (+507)', 'value' => 'PA:507'],
			['label' => 'PG (+675)', 'value' => 'PG:675'],
			['label' => 'PY (+595)', 'value' => 'PY:595'],
			['label' => 'PE (+51)', 'value' => 'PE:51'],
			['label' => 'PH (+63)', 'value' => 'PH:63'],
			['label' => 'PN (+64)', 'value' => 'PN:64'],
			['label' => 'PL (+48)', 'value' => 'PL:48'],
			['label' => 'PT (+351)', 'value' => 'PT351'],
			['label' => 'PR (+1-787)', 'value' => 'PR:787)'],
			['label' => 'PR (+1-939)', 'value' => 'PR:1939)'],
			['label' => 'QA (+974)', 'value' => 'QA:974'],
			['label' => 'CG (+242)', 'value' => 'CG:242'],
			['label' => 'RE (+262)', 'value' => 'RE:262'],
			['label' => 'RO (+40)', 'value' => 'RO:40'],
			['label' => 'RU (+7)', 'value' => 'RU:7'],
			['label' => 'RW (+250)', 'value' => 'RW:250'],
			['label' => 'BL (+590)', 'value' => 'BL:590'],
			['label' => 'SH (+290)', 'value' => 'SH:290'],
			['label' => 'KN (+1-869)', 'value' => 'KN:1869'],
			['label' => 'LC (+1-758)', 'value' => 'LC:1758'],
			['label' => 'MF (+590)', 'value' => 'MF:590'],
			['label' => 'PM (+508)', 'value' => 'PM:508'],
			['label' => 'VC (+1-784)', 'value' => 'VC:1784'],
			['label' => 'WS (+685)', 'value' => 'WS:685'],
			['label' => 'SM (+378)', 'value' => 'SM:378'],
			['label' => 'ST (+239)', 'value' => 'ST:239'],
			['label' => 'SA (+966)', 'value' => 'SA:966'],
			['label' => 'SN (+221)', 'value' => 'SN:221'],
			['label' => 'RS (+381)', 'value' => 'RS:381'],
			['label' => 'SC (+248)', 'value' => 'SC:248'],
			['label' => 'SL (+232)', 'value' => 'SL:232'],
			['label' => 'SG (+65)', 'value' => 'SG:65'],
			['label' => 'SX (+1-721)', 'value' => 'SX:1721'],
			['label' => 'SK (+421)', 'value' => 'SK:421'],
			['label' => 'SI (+386)', 'value' => 'SI:386'],
			['label' => 'SB (+677)', 'value' => 'SB:677'],
			['label' => 'SO (+252)', 'value' => 'SO:252'],
			['label' => 'ZA (+27)', 'value' => 'ZA:27'],
			['label' => 'KR (+82)', 'value' => 'KR:82'],
			['label' => 'SS (+211)', 'value' => 'SS:211'],
			['label' => 'ES (+34)', 'value' => 'ES:34'],
			['label' => 'LK (+94)', 'value' => 'LK:94'],
			['label' => 'SD (+249)', 'value' => 'SD:249'],
			['label' => 'SR (+597)', 'value' => 'SR:597'],
			['label' => 'SJ (+47)', 'value' => 'SJ:47'],
			['label' => 'SZ (+268)', 'value' => 'SZ:268'],
			['label' => 'SE (+46)', 'value' => 'SE:46'],
			['label' => 'CH (+41)', 'value' => 'CH:41'],
			['label' => 'SY (+963)', 'value' => 'SY:963'],
			['label' => 'TW (+886)', 'value' => 'TW:886'],
			['label' => 'TJ (+992)', 'value' => 'TJ:992'],
			['label' => 'TZ (+255)', 'value' => 'TZ:255'],
			['label' => 'TH (+66)', 'value' => 'TH:66'],
			['label' => 'TG (+228)', 'value' => 'TG:228'],
			['label' => 'TK (+690)', 'value' => 'TK:690'],
			['label' => 'TO (+676)', 'value' => 'TO:676'],
			['label' => 'TT (+1-868)', 'value' => 'TT:1868'],
			['label' => 'TN (+216)', 'value' => 'TN:216'],
			['label' => 'TR (+90)', 'value' => 'TR:90'],
			['label' => 'TM (+993)', 'value' => 'TM:993'],
			['label' => 'TC (+1-649)', 'value' => 'TC:1649'],
			['label' => 'TV (+688)', 'value' => 'TV:688'],
			['label' => 'VI (+1-340)', 'value' => 'VI:1340'],
			['label' => 'UG (+256)', 'value' => 'UG:256'],
			['label' => 'UA (+380)', 'value' => 'UA:380'],
			['label' => 'AE (+971)', 'value' => 'AE:971'],
			['label' => 'GB (+44)', 'value' => 'GB:44'],
			['label' => 'US (+1)', 'value' => 'US:1'],
			['label' => 'UY (+598)', 'value' => 'UY:598'],
			['label' => 'UZ (+998)', 'value' => 'UZ:998'],
			['label' => 'VU (+678)', 'value' => 'VU:678'],
			['label' => 'VA (+379)', 'value' => 'VA:379'],
			['label' => 'VE (+58)', 'value' => 'VE:58'],
			['label' => 'VN (+84)', 'value' => 'VN:84'],
			['label' => 'WF (+681)', 'value' => 'WF:681'],
			['label' => 'EH (+212)', 'value' => 'EH:212'],
			['label' => 'YE (+967)', 'value' => 'YE:967'],
			['label' => 'ZM (+260)', 'value' => 'ZM:260'],
			['label' => 'ZW (+263)', 'value' => 'ZW:263'],
		];

		protected static $aCurrencyNames = [
			'EUR' => ['label' => 'EUR (€)', 'value' => 'EUR'],
			'GBP' => ['label' => 'GBP (£)', 'value' => 'GBP'],
			'USD' => ['label' => 'USD ($)', 'value' => 'USD'],
		];

		protected static $aLanguageNames = [
			'de-de' => ['code' => 'de-de', 'label_en-us' => 'German', 'label_nl-nl' => 'Duits'],
			'en-us' => ['code' => 'en-us', 'label_en-us' => 'English', 'label_nl-nl' => 'Engels'],
			'es-es' => ['code' => 'es-es', 'label_en-us' => 'Spanish', 'label_nl-nl' => 'Spaans'],
			'fr-fr' => ['code' => 'fr-fr', 'label_en-us' => 'French', 'label_nl-nl' => 'Frans'],
			'it-it' => ['code' => 'it-it', 'label_en-us' => 'Italian', 'label_nl-nl' => 'Italiaans'],
			'nl-nl' => ['code' => 'nl-nl', 'label_en-us' => 'Dutch', 'label_nl-nl' => 'Nederlands'],
			'pt-pt' => ['code' => 'pt-pt', 'label_en-us' => 'Portuguese', 'label_nl-nl' => 'Portugees'],
		];

		public static function filterByRole(array $aOptions, ?string $sRole = null)
		{
			$aFilteredOptions = [];

			if(!is_string($sRole))
			{
				$sRole = clsModerator::getRole();
			}

			foreach($aOptions as $i => $aOption)
			{
				if(array_key_exists('roles', $aOption) && is_array($aOption['roles']))
				{
					if(in_array($sRole, $aOption['roles']))
					{
						$aFilteredOptions[] = $aOption;
					}
				}
				else
				{
					$aFilteredOptions[] = $aOption;
				}
			}

			return $aFilteredOptions;
		}

		public static function getAncestor(array &$aOptions, int $iRecordId)
		{
			foreach($aOptions as $aOption)
			{
				if($iOptionId = $aOption['record_id'] ?? $aOption['value'])
				{
					if($iOptionId == $iRecordId)
					{
						return $aOption;
					}
				}
			}

			return null;
		}

		public static function getAncestorId(array &$aOptions, int $iRecordId)
		{
			foreach($aOptions as $aOption)
			{
				if($iOptionId = $aOption['record_id'] ?? $aOption['value'])
				{
					if($iOptionId == $iRecordId)
					{
						return $aOption['record_parent'];
					}
				}
			}

			return null;
		}

		public static function getAncestorIds(array &$aOptions, int $iRecordId)
		{
			$aAncestorIds = [];

			while($iAncestorId = static::getAncestorId($aOptions, $iRecordId))
			{
				$aAncestorIds[] = $iAncestorId;
				$iRecordId = $iAncestorId;

				if(sizeof($aAncestorIds) >= 10)
				{
					break;
				}
			}

			return $aAncestorIds;
		}

		public static function getAncestors(array &$aOptions, int $iRecordId)
		{
			$aAncestors = [];

			while($aAncestor = static::getAncestor($aOptions, $iRecordId))
			{
				$aAncestors[] = $aAncestor;
				$iRecordId = ($aAncestor['record_parent'] ?? 0);

				if(sizeof($aAncestors) >= 10)
				{
					break;
				}
			}

			return $aAncestors;
		}

		public static function getCityOptions(array $aColors, array $aParams = [])
		{
			$aOptions = [];

			foreach(static::$aCities as $aCity)
			{
				if(!empty($aParams['add_province']))
				{
					$sLabel = $aCity['name'] . ' (' . $aCity['province_code'] . ')';
				}
				else
				{
					$sLabel = $aCity['name'];
				}

				$aOptions[] = ['label' => $sLabel, 'value' => $aCity['name'], 'province_name' => $aCity['province_name'], 'province_code' => $aCity['province_code'], 'country_code' => 'NL'];
			}

			return clsArray::toOptions($aOptions, $aParams);
		}

		public static function getColorOptions(array $aColors, array $aParams = [])
		{
			$aOptions = [];

			foreach($aColors as $sColor)
			{
				$sValue = strtolower($sColor);
				$sLabel = t(ucfirst($sValue), [], 'colors');

				if(!empty($aParams['prefix']))
				{
					$sValue = $aParams['prefix'] . $sValue;
				}

				if(!empty($aParams['suffix']))
				{
					$sValue .= $aParams['suffix'];
				}

				$aOptions[] = ['label' => $sLabel, 'value' => $sValue];
			}

			if(!empty($aParams['sort']))
			{
				$aOptions = static::sortByLabel($aOptions);
			}

			if(!empty($aParams['empty']))
			{
				array_unshift($aOptions, ['label' => (is_bool($aParams['empty']) ? '-' : $aParams['empty']), 'value' => '']);
			}

			return $aOptions;
		}

		public static function getCountryByCode(string $sCountryCode)
		{
			if(array_key_exists($sCountryCode, self::$aCountryNames))
			{
				return self::$aCountryNames[$sCountryCode];
			}

			return null;
		}

		public static function getCountryNameOptions(?array $aCountryCodes = null, string $sLanguageCode = 'en-us')
		{
			if(!in_array($sLanguageCode, ['nl-nl']))
			{
				$sLanguageCode = 'en-us';
			}

			$aOptions = [];

			if(is_array($aCountryCodes))
			{
				foreach($aCountryCodes as $sCountryCode)
				{
					if(array_key_exists($sCountryCode, self::$aCountryNames))
					{
						$aOptions[] = ['label' => self::$aCountryNames[$sCountryCode]['label_' . $sLanguageCode] . ' (' . $sCountryCode . ')', 'value' => $sCountryCode];
					}
				}
			}
			else
			{
				foreach(self::$aCountryNames as $sCountryCode => $aCountry)
				{
					$aOptions[] = ['label' => $aCountry['label_' . $sLanguageCode] . ' (' . $sCountryCode . ')', 'value' => $sCountryCode];
				}
			}

			return $aOptions;
		}

		public static function getCountryPhoneOptions(?array $aCountryCodes = null)
		{
			$aOptions = [];

			if(is_array($aCountryCodes))
			{
				foreach($aCountryCodes as $sCountryCode)
				{
					foreach(self::$aCountryPhones as $aOption)
					{
						if(clsString::startsWith($aOption['value'], $sCountryCode . ':'))
						{
							$aOptions[] = $aOption;
						}
					}
				}

				return $aOptions;
			}

			foreach(self::$aCountries as $sCountryCode => $aCountry)
			{
				return self::$aCountryPhones;
			}
		}

		public static function getCurrencyNameOptions(?array $aCurrencyCodes = null)
		{
			if(is_array($aCurrencyCodes))
			{
				$aOptions = [];

				foreach($aCurrencyCodes as $sCurrencyCode)
				{
					if(array_key_exists($sCurrencyCode, self::$aCurrencyNames))
					{
						$aOptions[] = self::$aCurrencyNames[$sCurrencyCode];
					}
				}

				return $aOptions;
			}
			else
			{

				return self::$aCurrencyNames;
			}
		}

		public static function getLabels(array $aOptions, bool $bSort = false, bool $bUnique = false)
		{
			$aLabels = [];

			foreach($aOptions as $aOption)
			{
				if(array_key_exists('label', $aOption))
				{
					$aLabels[] = $aOption['label'];
				}
				else
				{
					$aLabels[] = '';
				}
			}

			if($bSort)
			{
				usort($aLabels, 'strnatcasecmp');
			}

			if($bUnique)
			{
				$aLabels = array_unique($aLabels);
			}

			return $aLabels;
		}

		public static function getLabelByValue(array $aOptions, string $sValue, bool $bCaseSensitive = true)
		{
			$sValue = strval($sValue);

			foreach($aOptions as $aOption)
			{
				if($bCaseSensitive)
				{
					if(strcasecmp($aOption['value'], $sValue) === 0)
					{
						return $aOption['label'];
					}
				}
				elseif(strcmp($aOption['value'], $sValue) === 0)
				{
					return $aOption['label'];
				}
			}

			return null;
		}

		public static function getLabelsByValues(array $aOptions, array $aValues, bool $bCaseSensitive = true)
		{
			$aLabels = [];

			foreach($aValues as $sValue)
			{
				$sValue = strval($sValue);

				foreach($aOptions as $aOption)
				{
					if($bCaseSensitive)
					{
						if(strcasecmp($aOption['value'], $sValue) === 0)
						{
							$aLabels[] = $aOption['label'];
						}
					}
					elseif(strcmp($aOption['value'], $sValue) === 0)
					{
						$aLabels[] = $aOption['label'];
					}
				}
			}

			return $aLabels;
		}

		public static function getLanguageNameOptions(?array $aLanguageCodes = null, string $sLanguageCode = 'en-us')
		{
			if(!in_array($sLanguageCode, ['nl-nl']))
			{
				$sLanguageCode = 'en-us';
			}

			$aOptions = [];

			if(is_array($aLanguageCodes))
			{
				foreach($aLanguageCodes as $sCode)
				{
					if(array_key_exists($sCode, self::$aLanguageNames))
					{
						$aOptions[] = ['label' => self::$aLanguageNames[$sCode]['label_' . $sLanguageCode] . ' (' . $sCode . ')', 'value' => $sCode];
					}
				}
			}
			else
			{
				foreach(self::$aLanguageNames as $sCode => $aLanguage)
				{
					$aOptions[] = ['label' => $aLanguage['label_' . $sLanguageCode] . ' (' . $sCode . ')', 'value' => $sCode];
				}
			}

			return $aOptions;
		}

		public static function getLanguageNames()
		{
			return static::$aLanguageNames;
		}

		public static function getOnOffOptions(bool $bEmpty = false)
		{
			$aOptions = [];

			if($bEmpty)
			{
				$aOptions[] = ['label' => '-', 'value' => ''];
			}

			$aOptions[] = ['label' => t('On'), 'value' => '1'];
			$aOptions[] = ['label' => t('Off'), 'value' => '0'];

			return $aOptions;
		}

		public static function getOptionByLabel(array $aOptions, string $sLabel, bool $bCaseSensitive = true)
		{
			$sLabel = strval($sLabel);

			foreach($aOptions as $aOption)
			{
				if($bCaseSensitive)
				{
					if(strcasecmp($aOption['label'], $sLabel) === 0)
					{
						return $aOption;
					}
				}
				elseif(strcmp($aOption['label'], $sLabel) === 0)
				{
					return $aOption;
				}
			}

			return null;
		}

		public static function getOptionByValue(array $aOptions, string $sValue, bool $bCaseSensitive = true)
		{
			$sValue = strval($sValue);

			foreach($aOptions as $aOption)
			{
				if($bCaseSensitive)
				{
					if(strcasecmp($aOption['value'], $sValue) === 0)
					{
						return $aOption;
					}
				}
				elseif(strcmp($aOption['value'], $sValue) === 0)
				{
					return $aOption;
				}
			}

			return null;
		}

		public static function getOptionsByRecordParent(array $aOptions, int $iRecordParent = 0)
		{
			$aChildOptions = [];

			foreach($aOptions as $aOption)
			{
				if(array_key_exists('record_parent', $aOption) && ($aOption['record_parent'] == $iRecordParent))
				{
					$aChildOptions[] = $aOption;
				}
			}

			return $aChildOptions;
		}

        public static function getRandomOption(?array $aOptions)
        {
            if(empty($aOptions))
            {
                return null;
            }

            return $aOptions[array_rand($aOptions)];
        }

        public static function getRandomValue(?array $aOptions)
        {
            if(empty($aOptions))
            {
                return null;
            }

            return ($aOptions[array_rand($aOptions)]['value'] ?? null);
        }

        public static function getSelectOptions(array $aOptions, $xSelected = null)
		{
			$sHtml = '';
			$sLastGroup = '';

			foreach($aOptions as $aOption)
			{
				$bSelected = in_array(strval($aOption['value']), (is_array($xSelected) ? $xSelected : array($xSelected)));
				$bDisabled = !empty($aOption['disabled']);
				$iIndent = (empty($aOption['indent']) ? 0 : $aOption['indent']);
				$bHtml = !empty($aOption['html']);
				$sOptionClass = (empty($aOption['class']) ? '' : $aOption['class']);
				$sOptionAttributes = (empty($aOption['attributes']) ? '' : ' ' . trim($aOption['attributes']));
				$iGroupRepeat = 0;

				if(empty($aOption['group']))
				{
					if(!empty($sLastGroup))
					{
						$sHtml .= '</optgroup>';
					}

					$sLastGroup = '';
				}
				elseif($sLastGroup != $aOption['group'])
				{
					if(!empty($sLastGroup))
					{
						$sHtml .= '</optgroup>';
					}

					$sHtml .= '<optgroup label="' . clsString::escapeHtml($aOption['group']) . '">';
					$sLastGroup = $aOption['group'];
				}

				if(!empty($aOption['layer']) && is_numeric($aOption['layer']))
				{
					$iGroupRepeat = intval($aOption['layer']);
					$sOptionClass .= ($sOptionClass ? ' ' : '') . 'layer-' . intval($aOption['layer']);
				}

				if(!empty($aOption['indent']) && is_numeric($aOption['indent']))
				{
					$iGroupRepeat = intval($aOption['indent']);
					$sOptionClass .= ($sOptionClass ? ' ' : '') . 'indent-' . intval($aOption['indent']);
				}

				if($bHtml)
				{
					$sHtml .= '<option' . ($sOptionClass ? ' class="' . $sOptionClass . '"' : '') . ($bDisabled ? ' disabled="disabled"' : '') . ($bSelected ? ' selected="selected"' : '') . ' value="' . clsString::escapeHtml(strval($aOption['value'])) . '"' . (empty($aOption['title']) ? '' : ' title="' . clsString::escapeHtml($aOption['title']) . '"') . $sOptionAttributes . '><b>' . ($iIndent ? (str_repeat('----', $iIndent) . ' ') : '') . ($aOption['label']) . '</b></option>';
				}
				else
				{
					$sHtml .= '<option' . ($sOptionClass ? ' class="' . $sOptionClass . '"' : '') . ($bDisabled ? ' disabled="disabled"' : '') . ($bSelected ? ' selected="selected"' : '') . ' value="' . clsString::escapeHtml(strval($aOption['value'])) . '" title="' . clsString::escapeHtml(empty($aOption['title']) ? $aOption['label'] : $aOption['title']) . '"' . $sOptionAttributes . '>' . ($iIndent ? (str_repeat('----', $iIndent) . ' ') : '') . clsString::escapeHtml($aOption['label']) . '</option>';
				}
			}

			if(!empty($sLastGroup))
			{
				$sHtml .= '</optgroup>';
			}

			return $sHtml;
		}

		public static function getTranslations(array|string $aOptions, string $sLibrary = 'default')
		{
			foreach($aOptions as $i => $aOption)
			{
				if(!empty($aOption['label']))
				{
					$aOptions[$i]['label'] = clsLanguage::getText($sLibrary, $aOption['label']);
				}
			}

			return $aOptions;
		}

		public static function getTreeOptions(array $aOptions, int $iParentId = 0, int $iLayer = 0, string $sPrefix = '')
		{
			$aTreeOptions = [];

			if(sizeof($aOptions))
			{
				return static::_getTreeOptions($aOptions, $iParentId, $iLayer, $sPrefix);
			}

			return $aTreeOptions;
		}

		protected static function _getTreeOptions(array &$aOptions, int $iParentId = 0, int $iLayer = 0, string $sPrefix = '')
		{
			$aTreeOptions = [];

			foreach($aOptions as $k => $aOption)
			{
				if(!array_key_exists('record_parent', $aOption))
				{
					if(!$iParentId && empty($aOptions['value'])) // Capture empty values
					{
						$aTreeOptions[] = $aOption;
					}
				}
				elseif($aOption['record_parent'] == $iParentId)
				{
					$aOption['label'] = (($iLayer && $sPrefix) ? str_repeat($sPrefix, $iLayer) . ' ' : '') . $aOption['label'];
					$aOption['layer'] = $iLayer;
					$aOption['indent'] = $iLayer;
					$aOption['ancestor_ids'] = static::getAncestorIds($aOptions, ($aOption['record_id'] ?? $aOption['value']));

					$aTreeOptions[] = $aOption;

					$a = static::_getTreeOptions($aOptions, ($aOption['record_id'] ?? $aOption['value']), $iLayer + 1, $sPrefix);
					$aTreeOptions = array_merge($aTreeOptions, $a);
				}
			}

			return $aTreeOptions;
		}

		public static function getUnitOptions(mixed $aUnits, array $aParams = [])
		{
			$aUnitTypes = [
				'CONTENTS' => ['cc', 'µm3', 'mm3', 'cm3', 'm3', 'dam3', 'hm3', 'km3'],
				'DATE' => ['day', 'week', 'month', 'year', 'days', 'weeks', 'months', 'years'],
				'DISTANCE' => ['µm', 'mm', 'cm', 'dm', 'm', 'dam', 'hm', 'km'],
				'SURFACE' => ['µm2', 'mm2', 'cm2', 'dm2', 'm2', 'dam2', 'hm2', 'km2'],
				'TIME' => ['µs', 'ms', 's', 'i', 'h', 'second', 'minute', 'hour', 'seconds', 'minutes', 'hours'],
				'VOLUME' => ['µl', 'ml', 'cl', 'dl', 'l'],
				'WEIGHT' => ['µg', 'mg', 'gr', 'ounce', 'pound', 'kg'],
			];

			$aOptions = [];

			if(is_string($aUnits))
			{
				if(!empty($aUnitTypes[$aUnits]))
				{
					$aUnits = $aUnitTypes[$aUnits];
				}
			}

			if(is_array($aUnits))
			{
				foreach($aUnits as $sUnit)
				{
					foreach($aUnitTypes as $sType => $aValues)
					{
						if(in_array($sUnit, $aValues))
						{
							$sCode = $sType . ':' . $sUnit;
							$aOptions[] = ['label' => t($sCode, [], 'units'), 'value' => $sCode];
						}
					}
				}
			}

			if(!empty($aParams['empty']))
			{
				array_unshift($aOptions, ['label' => (is_bool($aParams['empty']) ? '-' : $aParams['empty']), 'value' => '']);
			}

			return $aOptions;
		}

		public static function getValueByLabel(array $aOptions, string $sLabel, bool $bCaseSensitive = true)
		{
			$sLabel = strval($sLabel);

			foreach($aOptions as $aOption)
			{
				if($bCaseSensitive)
				{
					if(strcasecmp($aOption['label'], $sLabel) === 0)
					{
						return $aOption['value'];
					}
				}
				elseif(strcmp($aOption['label'], $sLabel) === 0)
				{
					return $aOption['value'];
				}
			}

			return null;
		}

		public static function getValues(array $aOptions, bool $bSort = false, bool $bUnique = false)
		{
			$aValues = [];

			foreach($aOptions as $aOption)
			{
				if(array_key_exists('value', $aOption))
				{
					$aValues[] = $aOption['value'];
				}
				else
				{
					$aValues[] = '';
				}
			}

			if($bSort)
			{
				usort($aValues, 'strnatcasecmp');
			}

			if($bUnique)
			{
				$aValues = array_unique($aValues);
			}

			return $aValues;
		}

		public static function getYesNoOptions(array $aParams = [])
		{
			$aOptions = [];
			$aOptions[] = ['label' => t('Yes'), 'value' => '1'];
			$aOptions[] = ['label' => t('No'), 'value' => '0'];

			return clsArray::toOptions($aOptions, $aParams);
		}

		public static function getYesMaybeNoOptions(array $aParams = [])
		{
			$aOptions = [];
			$aOptions[] = ['label' => t('Yes'), 'value' => '1'];
			$aOptions[] = ['label' => t('Maybe'), 'value' => '2'];
			$aOptions[] = ['label' => t('No'), 'value' => '0'];

			return clsArray::toOptions($aOptions, $aParams);
		}

		public static function isValue(array $aOptions, mixed $aValues)
		{
			if(!is_array($aValues))
			{
				$aValues = [$aValues];
			}

			foreach($aOptions as $aOption)
			{
				if(array_key_exists('value', $aOption))
				{
					if(in_array($aOption['value'], $aValues))
					{
						return true;
					}
				}
			}

			return false;
		}

		public static function indentToLabel(array $aOptions, string $sPrefix = '----')
		{
			foreach($aOptions as $k => $v)
			{
				if(!empty($aOptions[$k]['indent']))
				{
					$aOptions[$k]['label'] = str_repeat($sPrefix, $aOptions[$k]['indent']) . ' ' . $aOptions[$k]['label'];
				}
			}

			return $aOptions;
		}

		public static function sortByIndexLabel(array $aOptions, ?bool $bEmptyValue = null)
		{
			$aOption = null;

			if(!empty($aOptions[0]) && ($aOptions[0]['value'] === ''))
			{
				$aOption = array_shift($aOptions);
			}

			$aOptions = clsCollection::sortByIndexLabel($aOptions);

			if($aOption)
			{
				array_unshift($aOptions, $aOption);
			}

			return $aOptions;
		}

		public static function sortByLabel(array $aOptions, ?bool $bEmptyValue = null)
		{
			$aOption = null;

			if(!empty($aOptions[0]) && ($aOptions[0]['value'] === ''))
			{
				$aOption = array_shift($aOptions);
			}

			$aOptions = clsCollection::sortByLabel($aOptions);

			if($aOption)
			{
				array_unshift($aOptions, $aOption);
			}

			return $aOptions;
		}

		public static function sortByValue(array $aOptions, ?bool $bEmptyValue = null)
		{
			$aOption = null;

			if(!empty($aOptions[0]) && ($aOptions[0]['value'] === ''))
			{
				$aOption = array_shift($aOptions);
			}

			$aOptions = clsCollection::sortByValue($aOptions);

			if($aOption)
			{
				array_unshift($aOptions, $aOption);
			}

			return $aOptions;
		}

		public static function toHtml(array $aOptions, ?string $sValue = null)
		{
			$sHtml = '';
			$sLastGroup = '';

			foreach($aOptions as $aOption)
			{
				$bSelected = ($aOption['value'] == $sValue);
				$bDisabled = !empty($aOption['disabled']);
				$bHtml = !empty($aOption['html']);
				$sOptionClass = (empty($aOption['class']) ? '' : $aOption['class']);
				$sOptionAttributes = (empty($aOption['attributes']) ? '' : ' ' . trim($aOption['attributes']));
				$sOptionDescription = (empty($aOption['option_description']) ? '' : $aOption['option_description']);
				$iGroupRepeat = 0;

				if(empty($aOption['group']))
				{
					if(!empty($sLastGroup))
					{
						$sHtml .= '</optgroup>';
					}

					$sLastGroup = '';
				}
				elseif($sLastGroup != $aOption['group'])
				{
					if(!empty($sLastGroup))
					{
						$sHtml .= '</optgroup>';
					}

					$sHtml .= '<optgroup label="' . clsString::escapeHtml($aOption['group']) . '">';
					$sLastGroup = $aOption['group'];
				}

				if(!empty($aOption['layer']) && is_numeric($aOption['layer']))
				{
					$iGroupRepeat = intval($aOption['layer']);
					$sOptionClass .= ($sOptionClass ? ' ' : '') . 'layer-' . intval($aOption['layer']);
				}

				if(!empty($aOption['indent']) && is_numeric($aOption['indent']))
				{
					$iGroupRepeat = intval($aOption['indent']);
					$sOptionClass .= ($sOptionClass ? ' ' : '') . 'indent-' . intval($aOption['indent']);
				}

				if($bHtml)
				{
					$sHtml .= '<option' . ($sOptionClass ? ' class="' . $sOptionClass . '"' : '') . ($sOptionDescription ? ' option-description="' . clsString::escapeHtml($sOptionDescription) . '"' : '') . ($bDisabled ? ' disabled="disabled"' : '') . ($bSelected ? ' selected="selected"' : '') . ' value="' . clsString::escapeHtml(strval($aOption['value'])) . '"' . (empty($aOption['title']) ? '' : ' title="' . clsString::escapeHtml($aOption['title']) . '"') . $sOptionAttributes . '><b>' . ($aOption['label']) . '</b></option>';
				}
				else
				{
					$sHtml .= '<option' . ($sOptionClass ? ' class="' . $sOptionClass . '"' : '') . ($sOptionDescription ? ' option-description="' . clsString::escapeHtml($sOptionDescription) . '"' : '') . ($bDisabled ? ' disabled="disabled"' : '') . ($bSelected ? ' selected="selected"' : '') . ' value="' . clsString::escapeHtml(strval($aOption['value'])) . '" title="' . clsString::escapeHtml(empty($aOption['title']) ? $aOption['label'] : $aOption['title']) . '"' . $sOptionAttributes . '>' . clsString::escapeHtml($aOption['label']) . '</option>';
				}
			}

			if(!empty($sLastGroup))
			{
				$sHtml .= '</optgroup>';
			}

			return $sHtml;
		}

		public static function toAnchor(array $aOption)
		{
			$sActionIcon = (empty($aOption['option_icon']) ? '' : fa($aOption['option_icon'], 40));
			$sActionClass = (empty($aOption['option_class']) ? '' : (' class="' . clsString::escapeHtml($aOption['option_class']) . '"'));
			$sActionTarget = (empty($aOption['option_target']) ? '' : (' target="' . clsString::escapeHtml($aOption['option_target']) . '"'));
			$sActionTitle = (empty($aOption['option_title']) ? '' : (' title="' . clsString::escapeHtml($aOption['option_title']) . '"'));

			$sActionCount = (empty($aOption['option_count']) ? '' : (' data-count="' . intval($aOption['option_count']) . '"'));
			$sActionCount .= (empty($aOption['option_data_count']) ? '' : (' data-count="' . intval($aOption['option_data_count']) . '"'));
			$sActionCount .= (empty($aOption['option_green_count']) ? '' : (' green-count="' . intval($aOption['option_green_count']) . '"'));
			$sActionCount .= (empty($aOption['option_yellow_count']) ? '' : (' yellow-count="' . intval($aOption['option_yellow_count']) . '"'));
			$sActionCount .= (empty($aOption['option_orange_count']) ? '' : (' orange-count="' . intval($aOption['option_orange_count']) . '"'));
			$sActionCount .= (empty($aOption['option_red_count']) ? '' : (' red-count="' . intval($aOption['option_red_count']) . '"'));
			$sActionCount .= (empty($aOption['option_blue_count']) ? '' : (' blue-count="' . intval($aOption['option_blue_count']) . '"'));

			if($sUrl = $aOption['option_url'] ?? $aOption['url'] ?? null)
			{
				$sActionUrl = $sUrl;

				if(substr($sActionUrl, 0, 1) == '/')
				{
					$sActionUrl = ROOT_URL . $sActionUrl;
				}

				if(stripos($sActionUrl, '{value}') === false)
				{
					$sActionUrl .= clsString::escapeUrl($aOption['value']);
				}
				else
				{
					$sActionUrl = str_ireplace('{value}', clsString::escapeUrl($aOption['value']), $sActionUrl);
				}

				return '<a' . $sActionClass . $sActionCount . $sActionIcon . ' href="' . clsString::escapeHtml($sActionUrl) . '"' . $sActionTarget . $sActionTitle . '>' . clsString::escapeHtml($aOption['label']) . '</a>';
			}
			elseif($sOnclick = $aOption['option_onclick'] ?? $aOption['onclick'] ?? null)
			{
				$sActionOnclick = $sOnclick;
				$sActionOnclick = str_replace('{value}', clsString::escapeJavascript($aOption['value']), $sActionOnclick);

				return '<div' . $sActionClass . $sActionCount . $sActionIcon . ' onclick="' . clsString::escapeHtml($sActionOnclick) . '"' . $sActionTitle . '>' . clsString::escapeHtml($aOption['label']) . '</div>';
			}
			elseif(clsString::startsWith($aOption['value'], 'https://') || clsString::startsWith($aOption['value'], 'http://'))
			{
				$sActionUrl = $aOption['value'];

				if(!$sActionTarget && !clsString::startsWith($sActionUrl, ROOT_URL))
				{
					$sActionTarget = ' target="_blank"';
				}

				return '<a' . $sActionClass . $sActionCount . $sActionIcon . ' href="' . clsString::escapeHtml($sActionUrl) . '"' . $sActionTarget . $sActionTitle . '>' . clsString::escapeHtml($aOption['label']) . '</a>';
			}
			elseif(clsString::startsWith($aOption['value'], '/'))
			{
				$sActionUrl = ROOT_URL . $aOption['value'];
				return '<a' . $sActionClass . $sActionCount . $sActionIcon . ' href="' . clsString::escapeHtml($sActionUrl) . '"' . $sActionTarget . $sActionTitle . '>' . clsString::escapeHtml($aOption['label']) . '</a>';
			}
			elseif(!empty($aOption['record_url']))
			{
				$sActionUrl = ROOT_URL . $aOption['record_url'];
				return '<a' . $sActionClass . $sActionCount . $sActionIcon . ' href="' . clsString::escapeHtml($sActionUrl) . '"' . $sActionTarget . $sActionTitle . '>' . clsString::escapeHtml($aOption['label']) . '</a>';
			}
			else
			{
				return '<div' . $sActionClass . $sActionCount . $sActionIcon . $sActionTitle . '>' . clsString::escapeHtml($aOption['label']) . '</div>';
			}
		}

		public static function toAnchorList(array $aOptions, $xActiveValue = null)
		{
			$sHtml = '<ul>';

			foreach($aOptions as $aOption)
			{
				if($sAnchor = static::toAnchor($aOption))
				{
                    $aClasses = [];
                    $bDisplay = true;

                    if(array_key_exists('display', $aOption))
                    {
                        $bDisplay = !empty($aOption['display']);
                    }

                    if(!empty($aOption['active']) || ($xActiveValue === $aOption['value']))
                    {
                        $aClasses[] = 'active';
                    }

                    if(array_key_exists('indent', $aOption) && is_numeric($aOption['indent']))
                    {
                        $aClasses[] = 'indent-' . intval($aOption['indent']);
                    }
                    
                    if($bDisplay)
                    {
                        $sHtml .= '<li' . ($aClasses ? ' class="' . implode(' ', $aClasses) . '"' : '') . '>' . $sAnchor . '</li>';
                    }
				}
			}

			$sHtml .= '</ul>';

			return $sHtml;
		}
	}