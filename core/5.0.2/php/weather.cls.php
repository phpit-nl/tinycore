<?php

    // API: https://weerlive.nl/api/toegang/index.php (User: phpit, Limited 300 requests per day)
    // https://weerlive.nl/api/weerlive_api_v2.php?key=demo&locatie=Meppel
    // https://weerlive.nl/api/weerlive_api_v2.php?key=demo&locatie=Meppel

    // Documentatie: https://weerlive.nl/delen.php
    /*
        LIVE DATA
        plaats	    de locatie
        timestamp	Unix timestamp van de waarneming
        time	    datum en tijd (CET) van de waarneming
        temp	    actuele temperatuur
        gtemp	    gevoelstemperatuur
        samenv	    omschrijving weersgesteldheid
        lv	        relatieve luchtvochtigheid
        windr	    windrichting
        windrgr	    windrichting in graden
        windms	    windsnelheid in meter per seconde
        windbft	    windkracht (Beaufort)
        windknp	    Windsnelheid in knopen
        windkmh	    Windsnelheid in km/h
        luchtd	    luchtdruk
        ldmmhg	    luchtdruk in mm-kwikdruk
        dauwp	    dauwpunt
        zicht	    zicht in km
        gr	        globale (zonne)straling in Watt/M2
        verw	    korte dagverwachting
        sup	        zon op
        sunder	    zon onder
        image	    afbeeldingsnaam
        alarm	    Geldt er een weerwaarschuwing? 1 = ja, 0 = nee
        lkop	    Weerwaarschuwing korte omschrijving
        ltekst	    Langere beschrijving van de waarschuwing
        wrschklr	KNMI kleurcode voor jouw regio
        wrsch_g	    Moment waarop de eerstkomende KNMI-waarschuwing geldt
        wrsch_gts	Timestamp van bovenstaande waarde
        wrsch_gc	KNMI kleurcode voor de eerstkomende waarschuwing

        WEEK DATA
        image	    afbeeldingsnaam
        max_temp	maximum temperatuur voor de dag
        min_temp	minimum temperatuur voor de dag
        windbft	    windkracht in Beaufort
        windkmh	    windsnelheid in km/h
        windms	    windsnelheid in meter per seconde
        windknp	    Windsnelheid in knopen
        windr	    windrichting
        windrgr	    windrichting in graden
        neersl_perc_dag	kans op neerslag per dag
        zond_perc_dag	kans op zon per dag

        DAG DATA en UUR DATA
        timestamp	Unix timestamp van de waarneming
        image	    afbeeldingsnaam
        temp	    verwachte temperatuur
        windbft	    windkracht in Beaufort
        windkmh	    windsnelheid in km/h
        windms	    windsnelheid in meter per seconde
        windknp	    Windsnelheid in knopen
        windr	    windrichting
        windrgr	    windrichting in graden
        neersl	    cumulatieve neerslag in mm in dit uur
        gr	        globale (zonne)straling in Watt/M2
    */
    class clsWeather
    {
        private $aData = null;
        private $sLocation = null;
        private $bUseCache = false;

        private static $aWeatherImages = ['bewolkt', 'bliksem', 'buien', 'hagel', 'halfbewolkt', 'halfbewolkt_regen', 'helderenacht', 'lichtbewolkt', 'mist', 'nachtbewolkt', 'nachtmist', 'regen', 'sneeuw', 'zonnig', 'zwaarbewolkt'];

        public function __construct(?string $sLocation = null, bool $bUseCache = true)
        {
            $this->sLocation = $sLocation;
            $this->bUseCache = $bUseCache;
        }

        public static function doSetup()
        {
            if(!clsDatabase::isTable('#_weather'))
            {
                $sql = "CREATE TABLE IF NOT EXISTS `#_weather` (
    `record_id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `record_created` INT(11) UNSIGNED DEFAULT NULL,
    `location` VARCHAR(100) DEFAULT NULL,
    `data` LONGTEXT DEFAULT NULL,
    PRIMARY KEY (`record_id`)
);";
                clsDatabase::execute($sql);
            }
        }

        public function getData(?string $sLocation = null)
        {
            $sLocation = ($sLocation ?? $this->sLocation);

            if(!empty($this->aData[$sLocation]))
            {
                return $this->aData[$sLocation];
            }
            elseif($this->bUseCache)
            {
                static::doSetup();

                $sql = "SELECT `data` FROM `#_weather` WHERE (`location` = '" . clsDatabase::escapeSql($sLocation) . "') AND (`record_created` >= '" . TIMESTAMP_BOD . "') ORDER BY `record_created` DESC LIMIT 1;";
                if($aRecord = clsDatabase::getRecord($sql))
                {
                    $this->aData[$sLocation] = json_decode($aRecord['data'], true);
                }
                elseif($aResponse = $this->loadData())
                {
                    $this->aData[$sLocation] = $aResponse;

                    $aRecordData = [
                        'record_created' => TIMESTAMP_NOW,
                        'location' => $sLocation,
                        'data' => $aResponse,
                    ];

                    clsDatabase::insertById('#_weather', null, $aRecordData);
                }
            }
            else
            {
                $this->aData[$sLocation] = $this->loadData();
            }

            return $this->aData[$sLocation];
        }


        /*
            FEITEN
            - In de winter is de goedkoopste periode om te laden doorgaans tussen 00:00 en 05:00
            - In de zomer is de goedkoopste periode om te laden doorgaans tussen 10:00 en 17:00
            - Het duurste moment om te laden is doorgaans tussen 17:30 en 21:30

            - Ik heb 3 identieke batterijen. Elke batterij heeft een capaciteit van +/- 4.4kWh.
            - 1 Batterij is voldoende voor eigen consumptie, de andere 2 batterijen zijn voor teruglevering aan het net (om te profiteren van de prijsverschillen tussen dal- en piekuren)
            - De batterij heeft een maximale laadcapaciteit van 1200w per uur, en wordt in 4u helemaal opgeladen
            - De batterij heeft een maximale onlaadcapaciteit van 800w per uur, en wordt in 5,5u helemaal ontladen

            - Het verschil tussen de inkoopprijs en de verkoopprijs is +/- 20ct. Dit betekent dat als je stroom inkoopt voor 20ct, je het voor minimaal 40ct moet verkopen om er iets aan te verdienen.
            - Het is dus soms verstandiger om vooral NIET te laden of te ontladen.

            - In de zomermaanden zijn de pieken het grootst, met negatieve prijzen tussen 12:00 en 16:00 tot wel -90ct. 
            - Dit betekend dat in deze periode maximaal stroom moet worden geladen (en de batterijen dus leeg moeten zijn).
            - Dat er tussen 17:30 en 21:30 stroom moet worden teruggeleverd aan het net.






            Laad strategie voor dagen met lage opbrengst zonnepanelen (winterperiode?).

            Batterij A (voor eigen gebruik)
            - Nooit laden tijdens piekuren (17:00-22:00) en (05:00-09:00)
            - Opladen (max 1200w) in goedkoopste periode, doorgaans snachts (01:00-05:00)
            - Overdag automatisch laden/ontladen afhankelijk van stroomgebruik/overschot (ga uit van minimale opbrengsten)

            Batterij B en C (voor terugleveren aan het net)
            - Nooit laden tijdens piekuren (17:00-22:00) en (05:00-09:00)
            - Zoek de 4 uren met de laagste energie prijs
                - Is de prijs lager dan 20ct, laad dan de batterij op
                - Is de prijs lager dan minimaal 20ct lager is dan de verkoopprijs tijdens de piekuren (17:30-21:30), laad dan de batterij op
                - Anders niet opladen
            - Zoek de 4 uren met de hoogste energie prijs
                - Is de prijs hoger dan 40ct, lever dan stroom terug aan het net
                - Is de prijs hoger dan minimaal 20ct hoger is dan de inkoopprijs tijdens de daluren van de volgende dag (01:00-05:00), lever dan stroom terug aan het net
                - Anders niet terugleveren




            Laad strategie voor dagen met hoge opbrengst zonnepanelen (zomerperiode?).

            Batterij A (voor eigen gebruik)
            - Nooit laden tijdens piekuren (17:00-22:00) en (05:00-09:00)
            - Zoek de 3 aaneengesloten uren met de laagste energie prijs
                - Laad batterij voor 3 uur op (1200w per uur)
                - Pas na deze uren de "automatisch laden en ontladen" strategie toe
            - Ontlaad (300w per uur) de batterij van 05:00-09:00 zodat de batterij helemaal leeg is
            - Vanaf 09:00 tot start van de volgende laadperiode, niet laden, zodat er zoveel mogelijk ruimte is in de batterij voor het opslaan van zonne-energie

            Batterij B en C (voor terugleveren aan het net)
            - Nooit laden tijdens piekuren (17:00-22:00) en (05:00-09:00)
            - Zoek de 4 aaneengesloten uren in de avond met de hoogste energie prijs - 17:00-21:00 of 17:30-21:30 of 18:00-22:00 of 18:30-22:30
                - Ontlaad beide batterijen (800w per uur)
            - Ontlaad (300w per uur) de batterij van 05:00-09:00 zodat de batterij helemaal leeg is




            Laad strategie voor dagen met gemiddelde opbrengst zonnepanelen (voorjaar/herfst?).

            Batterij A (voor eigen gebruik)
            - Nooit laden tijdens piekuren (17:00-22:00) en (05:00-09:00)
            - Zoek de 3 aaneengesloten uren met de laagste energie prijs
                - Laad batterij voor 3 uur op (1200w per uur)
                - Pas na deze uren de "automatisch laden en ontladen" strategie toe

            Batterij B en C (voor terugleveren aan het net)
            - Nooit laden tijdens piekuren (17:00-22:00) en (05:00-09:00)
            - Zoek de 4 aaneengesloten uren in de avond met de hoogste energie prijs - 17:00-21:00 of 17:30-21:30 of 18:00-22:00 of 18:30-22:30
                - Ontlaad beide batterijen (800w per uur)
            - Zoek de 6 aaneengesloten uren met de laagste energie prijs (11:00-18:00)
                - Laad beide batterijen (400w per uur)

        */

            // Geef per uur aan wat de verwachte laadbehoefte is (in Watt) van de batterij op basis van het weer en het seizoen.
        // Negatieve waarden betekenen dat er ontladen kan worden (bijvoorbeeld door zonnepanelen), positieve waarden betekenen dat er geladen moet worden.
        public function getChargerScheme()
        {
            $iMonth = date('n');
            $aScheme = [];

            if(($iMonth > 10) || ($iMonth < 3)) // Wintermaanden (november t/m februari) - minder opladen vanwege kou en sneeuw
            {
                $aScheme = [
                    ['charge' => 0], // 00:00
                    ['charge' => 1200], // 01:00
                    ['charge' => 1200], // 02:00
                    ['charge' => 1200], // 03:00
                    ['charge' => 1200], // 04:00
                    ['charge' => 0], // 05:00
                    ['charge' => 0], // 06:00
                    ['charge' => 0], // 07:00
                    ['charge' => 0], // 08:00
                    ['charge' => 0], // 09:00
                    ['charge' => 0], // 10:00
                    ['charge' => 0], // 11:00
                    ['charge' => 0], // 12:00
                    ['charge' => 0], // 13:00
                    ['charge' => 0], // 14:00
                    ['charge' => 0], // 15:00
                    ['charge' => 0], // 16:00
                    ['charge' => 0], // 17:00
                    ['charge' => 0], // 18:00
                    ['charge' => 0], // 19:00
                    ['charge' => 0], // 20:00
                    ['charge' => 0], // 21:00
                    ['charge' => 0], // 22:00
                    ['charge' => 0] // 23:00
                ];
            }
            else
            {
                $aScheme = [
                    ['charge' => 0], // 00:00
                    ['charge' => 0], // 01:00
                    ['charge' => 0], // 02:00
                    ['charge' => 0], // 03:00
                    ['charge' => 0], // 04:00
                    ['charge' => 0], // 05:00
                    ['charge' => 0], // 06:00
                    ['charge' => 0], // 07:00
                    ['charge' => 0], // 08:00
                    ['charge' => 0], // 09:00
                    ['charge' => 0], // 10:00
                    ['charge' => 0], // 11:00
                    ['charge' => 1200], // 12:00
                    ['charge' => 1200], // 13:00
                    ['charge' => 1200], // 14:00
                    ['charge' => 1200], // 15:00
                    ['charge' => 0], // 16:00
                    ['charge' => 0], // 17:00
                    ['charge' => 0], // 18:00
                    ['charge' => 0], // 19:00
                    ['charge' => 0], // 20:00
                    ['charge' => 0], // 21:00
                    ['charge' => 0], // 22:00
                    ['charge' => 0] // 23:00
                ];
            }

            return $aScheme;
        }

        public function getHourData(int $iHour, ?string $sLocation = null)
        {
            if(clsSyntax::isTime($iHour)) // hh:mm(:ss)
            {
                $iHour = intval(explode(':', $iHour)[0]);
            }

            if($aResponse = $this->getData($sLocation))
            {
                return $aResponse['uur_verw'][$iHour] ?? null;
            }

            return null;
        }

        public function getDayData(?string $sLocation = null)
        {
            if($aResponse = $this->getData($sLocation))
            {
                return $aResponse['uur_verw'];
            }

            return null;
        }

        public function getLiveData(?string $sLocation = null)
        {
            if($aResponse = $this->getData($sLocation))
            {
                return $aResponse['liveweer'];
            }

            return null;
        }

        public function getWeekData(?string $sLocation = null)
        {
            if($aResponse = $this->getData($sLocation))
            {
                return $aResponse['wk_verw'];
            }

            return null;
        }

        protected function loadData()
        {
            $sKey = defined('WEERLIVE_API_KEY') ? WEERLIVE_API_KEY : '7a9b8e6f34';

            $sUrl = 'https://weerlive.nl/api/weerlive_api_v2.php?key=' . clsString::escapeUrl($sKey) . '&locatie=' . clsString::escapeUrl($this->sLocation);
            if($sResponse = clsHttp::get($sUrl))
            {
                return json_decode($sResponse, true);
            }

            return null;
        }

        public static function getImagePath(string $sImage)
        {
            if(in_array($sImage, static::$aWeatherImages))
            {
                return '/images/weather/' . $sImage . '.png';
            }

            return null;
        }

        public static function getImageUrl(string $sImage)
        {
            if(in_array($sImage, static::$aWeatherImages))
            {
                return ROOT_URL . '/images/weather/' . $sImage . '.png';
            }

            return null;
        }
    }