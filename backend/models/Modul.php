<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "modul".
 *
 * @property int $id
 * @property string $nama_modul Nama modul/menu
 * @property string $label Label yang ditampilkan di sidebar
 * @property string|null $deskripsi Deskripsi modul
 * @property string|null $icon Icon class (ph-duotone ph-xxx)
 * @property int|null $urutan Urutan tampil di sidebar
 * @property bool|null $is_active Status aktif/nonaktif
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property SubModul[] $subModuls
 */
class Modul extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'modul';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['deskripsi', 'icon'], 'default', 'value' => null],
            [['urutan'], 'default', 'value' => 0],
            [['is_active'], 'default', 'value' => 1],
            [['nama_modul', 'label'], 'required'],
            [['urutan'], 'default', 'value' => null],
            [['urutan'], 'integer'],
            [['is_active'], 'boolean'],
            [['created_at', 'updated_at'], 'safe'],
            [['nama_modul', 'label'], 'string', 'max' => 100],
            [['deskripsi'], 'string', 'max' => 255],
            [['icon'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nama_modul' => 'Nama Modul',
            'label' => 'Label',
            'deskripsi' => 'Deskripsi',
            'icon' => 'Icon',
            'urutan' => 'Urutan',
            'is_active' => 'Is Active',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[SubModuls]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubModuls()
    {
        return $this->hasMany(SubModul::class, ['modul_id' => 'id']);
    }

    /**
     * Get count of sub modules
     *
     * @return int
     */
    public function getJumlahSubModul()
    {
        return $this->getSubModuls()->count();
    }

}
