<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%requests}}`.
 */
class m250603_091530_create_requests_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%requests}}', [
            'id' => $this->primaryKey(),
            'sender_id' =>$this->integer(),
            'receiver_id' =>$this->integer(),
            'message' =>$this->text(),
            'adopted' => $this->boolean()->defaultValue(0),
            'read' =>$this->boolean()->defaultValue(0),
            'created_at' =>$this->timestamp()->defaultExpression('CURRENT_TIMESTAMP()'),
        ]);

        $this->addForeignKey(
            'fk_requests_sender_id',
            'requests',
            'sender_id',
            'user',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_requests_receiver_id',
            'requests',
            'receiver_id',
            'user',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%requests}}');
    }
}
