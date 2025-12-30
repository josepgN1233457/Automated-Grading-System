<?php

namespace App\Services;

class RubricDefinition
{
    public static function projectManagement()
    {
        return [
            ['key'=>'group_information','title'=>'Group Information','max'=>9],
            ['key'=>'introduction','title'=>'Introduction','max'=>9],
            ['key'=>'project_scope','title'=>'Project Scope','max'=>9],
            ['key'=>'project_charter','title'=>'Project Charter','max'=>9],
            ['key'=>'mind_map','title'=>'Mind Map','max'=>9],
            ['key'=>'organisation_chart','title'=>'Organisation Chart','max'=>9],
            ['key'=>'wbs','title'=>'WBS','max'=>9],
            ['key'=>'gantt_chart','title'=>'Gantt Chart','max'=>9],
            ['key'=>'cost_estimation','title'=>'Cost Estimation','max'=>9],
            ['key'=>'network_diagram','title'=>'Network Diagram','max'=>9],
            ['key'=>'report_format','title'=>'Report Format','max'=>10],
        ];
    }
}

