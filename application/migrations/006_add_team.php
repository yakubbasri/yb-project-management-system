<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_Team extends CI_Migration {

	public function up()
	{
		$this->dbforge->add_field(array(
			'team_id' => array(
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => TRUE
			),
			'team_name' => array(
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => TRUE,
			),
            'team_list' => array(
                'type' => 'TEXT',
                'null' => TRUE,
			),
            'date_added DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP',
            'created_by' => array(
                'type' => 'INT',
                'constraint' => 1,
            ),
            'dt_updated' => array(
                'type' => 'DATETIME',
                'null' => TRUE,
            ),
            'team_status' => array(
                'type' => 'INT',
                'constraint' => 1,
                'default' => 1,
			),
		));
                
        $this->dbforge->add_key('team_id', TRUE);
		$this->dbforge->create_table('team', TRUE);
	}

	public function down()
	{
		$this->dbforge->drop_table('team');
	}
}
