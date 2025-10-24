<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%meetings}}`.
 */
class m250621_033311_create_meetings_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%meetings}}', [
            'id' => $this->primaryKey(),
            'date' => $this->date()->notNull(),
            'time' => $this->time()->notNull(),
            'mentor_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'status' => $this->integer()->notNull()->defaultValue(0),
            'title' => $this->string()->notNull(),
            'description' => $this->text(),
        ]);
        $this->addForeignKey(
            'fk_meetings_mentor_id',
            'meetings',
            'mentor_id',
            'user',
            'id',
            'CASCADE',
        );
        $this->addForeignKey(
            'fk_meetings_user_id',
            'meetings',
            'user_id',
            'user',
            'id',
            'CASCADE',
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%meetings}}');
    }
}
