<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_Phase extends CI_Migration {

	public function up()
	{
		$this->dbforge->add_field(array(
			'phase_id' => array(
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => TRUE
			),
            'phase_name' => array(
                'type' => 'VARCHAR',
                'constraint' => 100,
			)
		));
                
        $this->dbforge->add_key('phase_id', TRUE);
		$this->dbforge->create_table('phase', TRUE);
	}

	public function down()
	{
		$this->dbforge->drop_table('phase');
	}
}
