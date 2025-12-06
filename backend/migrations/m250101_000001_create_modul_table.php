<?php

use yii\db\Migration;

class m250101_000001_create_modul_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%modul}}', [
            'id' => $this->primaryKey(),
            'nama_modul' => $this->string(100)->notNull()->comment('Nama modul/menu'),
            'label' => $this->string(100)->notNull()->comment('Label yang ditampilkan di sidebar'),
            'deskripsi' => $this->string(255)->comment('Deskripsi modul'),
            'icon' => $this->string(50)->comment('Icon class (ph-duotone ph-xxx)'),
            'urutan' => $this->integer()->defaultValue(0)->comment('Urutan tampil di sidebar'),
            'is_active' => $this->boolean()->defaultValue(true)->comment('Status aktif/nonaktif'),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('idx_modul_urutan', '{{%modul}}', 'urutan');
        $this->createIndex('idx_modul_is_active', '{{%modul}}', 'is_active');

        // Insert default data
        $this->batchInsert('{{%modul}}',
            ['nama_modul', 'label', 'deskripsi', 'icon', 'urutan', 'is_active'],
            [
                ['konfigurasi', 'KONFIGURASI', 'Tatakelola Pengaturan Modul Dan User', 'ph-duotone ph-gear', 1, true],
            ]
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%modul}}');
    }
}
