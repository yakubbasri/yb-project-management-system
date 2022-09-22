<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_Task extends CI_Migration {

	public function up()
	{
		$this->dbforge->add_field(array(
			'task_id' => array(
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => TRUE
			),
            'project_id' => array(
                'type' => 'INT',
                'constraint' => 1,
			),
			'task_name' => array(
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => TRUE,
			),
            'staff_id' => array(
                'type' => 'INT',
                'constraint' => 1,
			),
            'phase_id' => array(
                'type' => 'INT',
                'constraint' => 1,
			),
			'task_description' => array(
                'type' => 'TEXT',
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
            'dt_updated' => array(
                'type' => 'DATETIME',
                'null' => TRUE,
            ),
            'created_by' => array(
                'type' => 'INT',
                'constraint' => 1,
            ),
            'task_status' => array(
                'type' => 'INT',
                'constraint' => 1,
                'default' => 1,
			),
            'dt_complete' => array(
                'type' => 'DATETIME',
                'null' => TRUE,
            ),
		));
                
        $this->dbforge->add_key('task_id', TRUE);
		$this->dbforge->create_table('task', TRUE);
	}

	public function down()
	{
		$this->dbforge->drop_table('task');
	}
}
