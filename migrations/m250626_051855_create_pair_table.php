<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%pair}}`.
 */
class m250626_051855_create_pair_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%pair}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer(),
            'mentor_id' => $this->integer(),
        ]);
        $this->addForeignKey(
            'fk_pair_user_id',
            'pair',
            'user_id',
            'user',
            'id',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk_pair_mentor_id',
            'pair',
            'mentor_id',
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
        $this->dropTable('{{%pair}}');
    }
}
