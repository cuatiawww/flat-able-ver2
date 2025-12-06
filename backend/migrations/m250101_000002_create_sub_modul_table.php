<?php

use yii\db\Migration;

class m250101_000002_create_sub_modul_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%sub_modul}}', [
            'id' => $this->primaryKey(),
            'modul_id' => $this->integer()->notNull()->comment('ID modul parent'),
            'nama_sub_modul' => $this->string(100)->notNull()->comment('Nama sub modul'),
            'label' => $this->string(100)->notNull()->comment('Label yang ditampilkan'),
            'route' => $this->string(255)->comment('Route URL (contoh: site/index)'),
            'icon' => $this->string(50)->comment('Icon class (ph-duotone ph-xxx)'),
            'urutan' => $this->integer()->defaultValue(0)->comment('Urutan tampil'),
            'is_active' => $this->boolean()->defaultValue(true)->comment('Status aktif/nonaktif'),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('idx_sub_modul_modul_id', '{{%sub_modul}}', 'modul_id');
        $this->createIndex('idx_sub_modul_urutan', '{{%sub_modul}}', 'urutan');
        $this->createIndex('idx_sub_modul_is_active', '{{%sub_modul}}', 'is_active');

        $this->addForeignKey(
            'fk_sub_modul_modul',
            '{{%sub_modul}}',
            'modul_id',
            '{{%modul}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Insert default data
        $this->batchInsert('{{%sub_modul}}',
            ['modul_id', 'nama_sub_modul', 'label', 'route', 'icon', 'urutan', 'is_active'],
            [
                [1, 'navigasi', 'NAVIGASI', 'sub-modul/index', 'ph-duotone ph-navigation', 1, true],
                [1, 'modul', 'MODUL', 'modul/index', 'ph-duotone ph-squares-four', 2, true],
            ]
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_sub_modul_modul', '{{%sub_modul}}');
        $this->dropTable('{{%sub_modul}}');
    }
}
