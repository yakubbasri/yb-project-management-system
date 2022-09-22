<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_Access_Token extends CI_Migration {

	public function up()
	{
		$this->dbforge->add_field(array(
			'access_token_id' => array(
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => TRUE
			),
			'origin_whatsapp_number' => array(
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => TRUE,
			),
            'access_token' => array(
                'type' => 'TEXT',
                'null' => TRUE,
			),
            'third_party' => array(
                'type' => 'INT',
                'constraint' => '11',
                'null' => TRUE,
			),
            'client_id' => array(
                'type' => 'TEXT',
                'null' => TRUE,
			),
            'client_key' => array(
                'type' => 'TEXT',
                'null' => TRUE,
			),
            'api_url' => array(
                'type' => 'VARCHAR',
                'constraint'=> 255,
                'null' => TRUE,
			),
            'status' => array(
                'type' => 'INT',
                'constraint' => 1,
                'default' => 1,
			),
            'access_token_expired' => array(
                'type' => 'DATETIME',
                'null' => TRUE,
            ),
		));
                
        $this->dbforge->add_key('access_token_id', TRUE);
		$this->dbforge->create_table('access_token', TRUE);
	}

	public function down()
	{
		$this->dbforge->drop_table('access_token');
	}
}
