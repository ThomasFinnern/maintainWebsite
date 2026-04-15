<?php

namespace Finnern\maintainWebsite\src;

require_once 'autoload/autoload.php';

use Finnern\maintainWebsite\src\tasksLib\commandLineLib;
use Finnern\maintainWebsite\src\tasksLib\tasks;

$HELP_MSG = <<<EOT
    >>>
    maintainWebCmd module

    ToDo: option commands , example
    ToDo: \$tasks: ? type of input in swich 

    <<<
    EOT;

/*================================================================================
main (used from command line)
================================================================================*/

$optDefinition    = "t:c:f:o:h12345";
$isPrintArguments = false;

[$inArgs, $options] = commandLineLib::argsAndOptions($argv, $optDefinition, $isPrintArguments);

$LeaveOut_01 = true;
$LeaveOut_02 = true;
$LeaveOut_03 = true;
$LeaveOut_04 = true;
$LeaveOut_05 = true;

/*--------------------------------------------
variables
--------------------------------------------*/

$collectedTasks = new tasks;

$tasksLine = '';
//$tasksLine = ' task:git_checkout' . ' /type=component' . ' /srcRoot="./../../RSGallery2_J4"' //    . ' /isNoRecursion=true'
//    . ' /buildDir="./../.packages"'//    . ' /adminPath='
//;

$tasksFile = '../../maintainWebsite/src/git_tsk_files/git_checkout_p504.tsk';

foreach ($options as $idx => $option)
{
    print ("idx: " . $idx . PHP_EOL);
    print ("option: " . $option . PHP_EOL);

    switch ($idx)
    {
        case 't':
            $tasksLine = $option;
            break;

        case 'f':
            $tasksFile = $option;
            break;

        // separate list of task files
        case 'c':
            $collectedTasks->extractTasksFromFile($option);
            break;

        case 'o':
            $optionFiles[] = $option;
            break;

        case "h":
            exit($HELP_MSG);

        case "1":
            $LeaveOut_01 = true;
            print("LeaveOut_01");
            break;
        case "2":
            $LeaveOut_02 = true;
            print("LeaveOut__02");
            break;
        case "3":
            $LeaveOut_03 = true;
            print("LeaveOut__03");
            break;
        case "4":
            $LeaveOut_04 = true;
            print("LeaveOut__04");
            break;
        case "5":
            $LeaveOut_05 = true;
            print("LeaveOut__05");
            break;

        default:
            print("Option not supported '" . $option . "'");
            break;
    }
}

$start = commandLineLib::print_header($options, $inArgs);

/*----------------------------------------------------------
   collect task
----------------------------------------------------------*/

//--- create class object ---------------------------------

$oMaintainWebTask = new maintainWebTasks(); // $basePath, $tasksLine
$tasks            = new tasks();

//--- extract tasks from string or file ------------------

if (!empty ($tasksFile))
{
    print ("taskFile found: " . $tasksFile . PHP_EOL);
    $tasks = $tasks->extractTasksFromFile($tasksFile);
}
else
{
    if ($collectedTasks->count() > 0)
    {
        $tasks->assignTasks($collectedTasks);
    }
    else
    {
        print ("tasksFile empty, TaskLine: " . $tasksLine . PHP_EOL);
        $tasks = $tasks->extractTasksFromString($tasksLine);
//        if (empty ($testTasks))
        if (count($tasks->tasks) == 0)
        {
            print ("!!! Error no tasks created by taskline: " . $tasksLine . '"' . PHP_EOL);
        }
    }
}

//function patchResourceOption(tasks $tasks, string $taskFile)
//{
//    // check all tasks
//    foreach ($tasks->tasks as $task)
//    {
//        // Check in options
//        $options = $task->options;
//
//        // on request found
//        if ($options->hasOption('isCreateAutoResponseFile', true))
//        {
//            //--- create and assign responseFile ------------------------------------------
//
//            // Value set for 'auto response file required'
//            $option = $options->getOption('isCreateAutoResponseFile');
//            if (!empty($option->value))
//            {
//                // New name
//                $responseFile = substr($taskFile, 0, -4) . '.json';
//                // add option
//                $options->addOptionByValue('responseFile', $responseFile);
//
//                // delete flag
//                $options->delOption('isCreateAutoResponseFile', true);
//            }
//        }
//
//    }
//}
//
//if (!empty ($tasksFile))
//{
//    // create resource file option on  requested
//    patchResourceOption($tasks, $tasksFile);
//
//}

print ($tasks->text());

/*----------------------------------------------------------
   assign tasks to CurlApiTask class
----------------------------------------------------------*/

// //--- extract tasks from string or file ---------------------------------

// if ($tasksFile != "") {
// $hasError = $oCurlApiTask->extractTasksFromFile($tasksFile);
// if (!empty ($hasError)) {
// print ("!!! Error on function extractTasksFromFile:" . $hasError
// . ' path: ' . $basePath . PHP_EOL);
// }

// } else {
// if ($collectedTasks->count() > 0) {
// $testTasks = $oCurlApiTask->assignTasks($collectedTasks);
// } else {
// $testTasks = $oCurlApiTask->extractTasksFromString($tasksLine);
// //if (!empty ($hasError)) {
// //    print ("!!! Error on function extractTasksFromString:" . $hasError
// //        . ' path: ' . $basePath . PHP_EOL);
// //}
// }
// }

// print ($oCurlApiTask->tasksText());

/*--------------------------------------------------
   execute tasks
--------------------------------------------------*/

if (empty ($hasError))
{

    //--- assign tasks ---------------------------------

    $oMaintainWebTask->assignTasks($tasks);

    // print ($oCurlApiTask->text() . PHP_EOL);

    //--- execute tasks ---------------------------------

    // create task classes, when task execute is issued the task does execute
    $hasError = $oMaintainWebTask->execute();

    if ($hasError)
    {
        print ("%%% doFileTaskCmd Error: " . $hasError . " on execute task: " . $oMaintainWebTask->actTaskName . PHP_EOL);
    }

    if (!$hasError)
    {
//        print ($oCurlApiTask->text() . PHP_EOL);
    }
}

commandLineLib::print_end($start);

print ("--- end  ---" . PHP_EOL);
