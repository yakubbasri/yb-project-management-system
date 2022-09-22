<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_Project extends CI_Migration {

	public function up()
	{
		$this->dbforge->add_field(array(
			'project_id' => array(
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => TRUE
			),
			'project_name' => array(
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => TRUE,
			),
			'project_description' => array(
                'type' => 'TEXT',
                'null' => TRUE,
			),
            'phase_id' => array(
                'type' => 'INT',
                'constraint' => '1',
                'null' => TRUE,
			),
            'team_id' => array(
                'type' => 'INT',
                'constraint' => '1',
                'null' => TRUE,
			),
            'start_date' => array(
                'type' => 'DATETIME',
                'null' => TRUE,
            ),
            'end_date' => array(
                'type' => 'DATETIME',
                'null' => TRUE,
            ),
            'date_created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP',
            'dt_update' => array(
                'type' => 'DATETIME',
                'null' => TRUE,
            ),
            'created_by' => array(
                'type' => 'INT',
                'constraint' => 1,
            ),
            'project_status' => array(
                'type' => 'INT',
                'constraint' => 1,
                'default' => 1,
			),
            'dt_complete' => array(
                'type' => 'DATETIME',
                'null' => TRUE,
            ),
		));
                
        $this->dbforge->add_key('project_id', TRUE);
		$this->dbforge->create_table('project', TRUE);
	}

	public function down()
	{
		$this->dbforge->drop_table('project');
	}
}
