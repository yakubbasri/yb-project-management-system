<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_Staff_Main extends CI_Migration {

	public function up()
	{
		$this->dbforge->add_field(array(
			'staff_id' => array(
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => TRUE
			),
			'staff_name' => array(
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => TRUE,
			),
			'username' => array(
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => TRUE,
			),
            'phone_tel' => array(
                'type' => 'TEXT',
                'null' => TRUE,
            ),
            'password' => array(
                'type' => 'TEXT',
                'null' => TRUE,
            ),
            'role' => array(
                'type' => 'INT',
                'constraint' => 1,
			),
            'staff_status' => array(
                'type' => 'INT',
                'constraint' => 1,
                'default' => 1,
			),
            'dt_added DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP',
            'dt_update' => array(
                'type' => 'DATETIME',
                'null' => TRUE,
            ),
            'created_by' => array(
                'type' => 'INT',
                'constraint' => 1,
                'null' => TRUE,
            ),
		));
                
        $this->dbforge->add_key('staff_id', TRUE);
		$this->dbforge->create_table('staff_main', TRUE);
	}

	public function down()
	{
		$this->dbforge->drop_table('staff_main');
	}
}
