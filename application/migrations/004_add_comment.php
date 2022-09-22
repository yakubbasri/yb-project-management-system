<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_Comment extends CI_Migration {

	public function up()
	{
		$this->dbforge->add_field(array(
			'comment_id' => array(
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => TRUE
			),
            'task_id' => array(
                'type' => 'INT',
                'constraint' => 1,
			),
            'staff_id' => array(
                'type' => 'INT',
                'constraint' => 1,
			),
			'comment' => array(
                'type' => 'TEXT',
                'null' => TRUE,
			),
            'dt_added DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP',
            'read_status' => array(
                'type' => 'INT',
                'constraint' => 1,
                'default' => 0,
			),
		));
                
        $this->dbforge->add_key('comment_id', TRUE);
		$this->dbforge->create_table('comment', TRUE);
	}

	public function down()
	{
		$this->dbforge->drop_table('comment');
	}
}
