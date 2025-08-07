<?php
/**
 * Создание sitemap в формате XML
 */

require 'bot.php';

$bootstrap->initMVC();

abstract class SiteMapXML extends Base_Bot {

    const FILE_LIMIT	= 10000;

    public $sIndexFileName	= '';
    public $sLinkFileName	= '';
    public $sCurrentDate	= '';
    public $oView			= null;

    protected $TMP_DIR		= '';
    protected $INDEX_DIR	= '';
    protected $INDEX_FILE	= '';
    protected $LINK_FILE	= '';

    protected $hIndexFile	= null;
    protected $hLinkFile	= null;
    protected $nIndexCnt	= 0;
    protected $nLinkCnt		= 0;
    protected $asMapFiles	= array();

// common {
    protected abstract function SERVER_NAME();

    protected function initXML($args){
        if(! is_array($args))
            throw new Exception("Init argument must be an array");

        foreach($args as $key => $value)
            $this->$key = $value;

        $dir = Zend_Registry::get('config')->path->public . $this->INDEX_DIR;
        if (!is_dir($dir)) {
            mkdir($dir, 0644, true);
        }

        $this->sIndexFileName	= Zend_Registry::get('config')->path->tmp . $this->TMP_DIR . $this->INDEX_FILE;
        $this->sLinkFileName	= Zend_Registry::get('config')->path->tmp . $this->TMP_DIR . $this->LINK_FILE;

        $dtNow = new Zend_Date();
        $this->sCurrentDate = $dtNow->toString('yyyy-MM-dd');

        $this->oView = Zend_Layout::getMvcInstance()->getView();
    }

    protected function completeXML(){
        // close files
        $this->CloseLinkFile();
        $this->CloseIndexFile();

        // move results from tmp dir to web site dir
        $this->MoveResult();
    }

    protected function OpenFile($sFileName, &$hFile){
        $hFile = fopen($sFileName, 'w');
        if(! $hFile)
            throw new Exception("Can't open file: $sFileName");

        $this->asMapFiles[] = $sFileName;
    }

    protected function CloseFile(&$hFile){
        fclose($hFile);
        $hFile = null;
    }

    protected function OpenXMLFile($sFileName, &$hFile, $sRoot){
        $this->OpenFile($sFileName, $hFile);

        fwrite($hFile, '<?xml version="1.0" encoding="utf-8"?>'."\n");
        fwrite($hFile, '<' . $sRoot . ' xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n");
    }

    protected function MoveResult(){
        // move result files
        $destPath = Zend_Registry::get('config')->path->public . $this->INDEX_DIR;
        foreach($this->asMapFiles as $sFile){
            $sName = pathinfo($sFile, PATHINFO_BASENAME);
            rename($sFile, $destPath . $sName);
        }
    }
// common }

// sitemap index file {
    protected function InitIndexFile(){
        $this->OpenXMLFile($this->sIndexFileName, $this->hIndexFile, 'sitemapindex');
    }

    protected function WriteIndexFile($sURL, $sDate){
        if(! $this->hIndexFile)
            $this->InitIndexFile();

        if($this->nIndexCnt > self::FILE_LIMIT){
            $this->CloseIndexFile();
            throw new Exception('IndexMapFile exeeds lines limit ' . self::FILE_LIMIT);
        }

        fwrite($this->hIndexFile, "\t<sitemap>\n");
        fwrite($this->hIndexFile, "\t\t<loc>".$this->oView->escape($sURL)."</loc>\n");
        fwrite($this->hIndexFile, "\t\t<lastmod>$sDate</lastmod>\n");
        fwrite($this->hIndexFile, "\t</sitemap>\n");
    }

    protected function CloseIndexFile(){
        if(! $this->hIndexFile)
            return;

        // Добавим ссылку на список из урлов оптимизированных страниц.
        $this->WriteIndexFile($this->SERVER_NAME() . '/' . $this->INDEX_DIR . 'Pages.xml', $this->sCurrentDate);
        fwrite($this->hIndexFile, "</sitemapindex>\n");
        $this->CloseFile($this->hIndexFile);
    }
// sitemap index file }

// sitemap url file {
    protected function InitLinkFile(){
        $this->nIndexCnt++;
        $this->WriteIndexFile($this->SERVER_NAME() . '/' . $this->INDEX_DIR . sprintf($this->LINK_FILE, $this->nIndexCnt), $this->sCurrentDate);
        $this->nLinkCnt = 0;
        $this->OpenXMLFile(sprintf($this->sLinkFileName, $this->nIndexCnt), $this->hLinkFile, 'urlset');
    }

    protected function WriteLinkFile($sURL, $sDate){
        if(! $this->hLinkFile || ($this->nLinkCnt + 1) > self::FILE_LIMIT){
            $this->CloseLinkFile();
            $this->InitLinkFile();
        }
        $this->nLinkCnt++;

        fwrite($this->hLinkFile, "\t<url>\n");
        fwrite($this->hLinkFile, "\t\t<loc>".$sURL."</loc>\n");
        fwrite($this->hLinkFile, "\t\t<lastmod>$sDate</lastmod>\n");
        fwrite($this->hLinkFile, "\t\t<changefreq>daily</changefreq>\n");
        fwrite($this->hLinkFile, "\t</url>\n");

        if(! ($this->nLinkCnt % 1000)){
            usleep(10);
        }
    }

    protected function CloseLinkFile(){
        if(! $this->hLinkFile)
            return;

        fwrite($this->hLinkFile, "</urlset>\n");
        $this->CloseFile($this->hLinkFile);
    }
// sitemap url file }

}

class SiteMap extends SiteMapXML{

    const SQL_LIMIT		= 1000;

    protected function SERVER_NAME(){
        return Zend_Registry::get('config')->site;
    }

    protected function WriteStaticLinks(){
        foreach(['partner', 'seller', 'services', 'visa', 'avia', 'railway', 'hotels', 'privacy', 'conditions',
                    'termsofuse', 'howitworks'] as $link) {
            $this->WriteLinkFile($this->oView->escape($this->SERVER_NAME() . '/ru/' . $link), $this->sCurrentDate);
        }
    }

    protected function WriteEventLinks(){
        $aoSection = $this->model()->section()->getSiteList();
        foreach ($aoSection as $oSection) {
            $opt = (object)[];
            $opt->type = CmsModel::EVENTS;
            $opt->status = CmsModel::PUBLIC;
            $opt->section = $oSection->id;
            $aoCms = $this->model()->cms()->getList($opt);
            if (count($aoCms) > 1) {
                foreach ($aoCms as $oCms) {
                    $this->WriteLinkFile($this->oView->escape($this->SERVER_NAME() . '/ru/events/article/' . $oCms->id), $this->sCurrentDate);
                }
            } else {
                $this->WriteLinkFile($this->oView->escape($this->SERVER_NAME() . '/ru/events/' . $oSection->id), $this->sCurrentDate);
            }
        }
    }

    protected function WriteServiceLinks(){
        $nCnt = 0;

        $nStartID = 0;
        for (; ;) {
            $opt = (object)[
                'limit' => self::SQL_LIMIT,
                'offset' => $nStartID,
            ];
            $aoService = $this->model()->service()->getSaleList(ServiceModel::ANY, $opt);

            foreach ($aoService as $oService) {
                $nID = $oService->id;

                if ($oService->type == ServiceModel::TOUR)
                    $url = $this->SERVER_NAME() . '/ru/tour/' . $nID;
                else
                    $url = $this->SERVER_NAME() . '/ru/excursion/' . $nID;

                $this->WriteLinkFile($this->oView->escape($url), $this->sCurrentDate);
                $nCnt++;

                $nStartID = $nID;
            }

            usleep(10);
            echo $nCnt . "\n";

            if (count($aoService) != self::SQL_LIMIT)
                break;
        }

        echo "Total service count=$nCnt\n";
    }

    protected function run(){
        // init sitemap
        $this->initXML(array(
            'TMP_DIR'		=> '',
            'INDEX_DIR'		=> 'media/sitemap/',
            'INDEX_FILE'	=> 'IndexSiteMap.xml',
            'LINK_FILE'		=> 'Links-%d.xml',
        ));

        // main work
        $time_start = microtime(1);

        $this->WriteStaticLinks();

        $this->WriteServiceLinks();
        $this->WriteEventLinks();

        $this->completeXML();

        $time_end = microtime(1);
        echo "Total time ".($time_end - $time_start).", sec\n";

    }

}

$bot = new SiteMap();
$bot->execute();
