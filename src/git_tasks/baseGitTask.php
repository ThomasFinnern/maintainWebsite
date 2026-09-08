<?php

namespace Finnern\maintainWebsite\src\git_tasks;

use AllowDynamicProperties;
//use Finnern\maintainWebsite\src\lib\dirs;
use Finnern\maintainWebsite\src\tasksLib\baseExecuteTasks;
use Finnern\maintainWebsite\src\tasksLib\option;

//use Finnern\maintainWebsite\src\tasksLib\option;

//enum eDataFileType: string
//{
//    case json = 'json';
//    case base64 = 'base64';
//}
//

/**
 * Base class prepares for filename list
 */
#[AllowDynamicProperties]
class baseGitTask extends baseExecuteTasks
{
//    // task name
//    public string $webFolder = '';
//
//    public string $branch = "";
//    public string $joomlaToken = "";
//    public string $joomlaTokenFile = "";
//    public string $accept = "application/vnd.api+json";
//    public string $contentType = "application/json";
//    public string $responseFile = "";
//
//    //public \stdClass $params;
//    public $params = [];
//    public string $paramsFile = "";
//
//    public string $dataFile = "";
//    public eDataFileType $dataFileType = eDataFileType::json;
//    protected string $httpFile = "";
//
//    // ToDo: address as parameters instead (then update *.tsk afterwards)
//    protected string $page_offset = ""; // page[offset] => page%5Boffset%5D
//    protected string $page_limit = ""; // page[limit] => page%5Blimit%5D
//
//    //protected bool $isExitOnErrorResult = false;
//    protected bool $isExitOnErrorResult = true;
//    protected bool $isLoadResponseFile = true;
//    protected bool $isKeepResponseJson = true;
//

// ToDo:    protected array $urlParams = [];  // list of additional parameters multiple lines  of test01=1]

//    protected string $yyy = "";
//    protected string $yyy = "";
//    protected string $yyy = "";
//    protected string $yyy = "";
//    protected string $yyy = "";
//    protected string $yyy = "";

//    protected \curlHandle|false $oCurl;

    //  file lines
    protected array $lines = [];

    /*--------------------------------------------------------------------
    construction
    --------------------------------------------------------------------*/
    private string $webFolder;
    private string $branch;
    private string $filePathName;

    public function __construct()
    {
        parent::__construct();

        try
        {

//            $this->oCurl = curl_init();

            // $this->params = new \stdClass();

        }
        catch (\Exception $e)
        {
            echo '!!! Error: Exception: ' . $e->getMessage() . PHP_EOL;
        }
        // print('exit __construct: ' . $hasError . PHP_EOL);
    }

    // Task name with options
    public function assignBaseOption(option $option): bool
    {
        $isBaseOption = false;

        switch (strtolower($option->name))
        {
            case strtolower('webFolder'):
                print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                $this->webFolder = $option->value;
                $isBaseOption    = true;
                break;

            case strtolower('branch'):
                print ('     option ' . $option->name . ': "' . $option->value . '"' . PHP_EOL);
                $this->branch = $option->value;
                $isBaseOption = true;
                break;

            default:

                break;
        } // switch

        return $isBaseOption;
    }

    public function text(): string
    {
        $ident = "   ";

        $OutTxt = $ident . "------------------------------------------" . PHP_EOL;
//        $OutTxt .= "--- baseCurlTask --------" . PHP_EOL;

        $OutTxt .= $ident . "webFolder: '" . $this->webFolder . "'" . PHP_EOL;
        $OutTxt .= $ident . "branch: '" . $this->branch . "'" . PHP_EOL;

//        $OutTxt .=  $ident . "task: '" . $this->task . "'" . PHP_EOL;
//        $OutTxt .=  $ident . "task: '" . $this->task . "'" . PHP_EOL;

        return $OutTxt;
    }

    public function writeFile(string $fileName = '', $lines = []): int
    {
        if (empty($fileName))
        {
            $fileName = $this->filePathName;
        }

        if (empty($lines))
        {
            $lines = $this->lines;
        }

        $content = implode(PHP_EOL, $lines);

        file_put_contents($fileName, $content);

        // ToDo: try catch , return $hasError
        return 0;
    }


} // class
