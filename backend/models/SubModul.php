<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "sub_modul".
 *
 * @property int $id
 * @property int $modul_id ID modul parent
 * @property string $nama_sub_modul Nama sub modul
 * @property string $label Label yang ditampilkan
 * @property string|null $route Route URL (contoh: site/index)
 * @property string|null $icon Icon class (ph-duotone ph-xxx)
 * @property int|null $urutan Urutan tampil
 * @property bool|null $is_active Status aktif/nonaktif
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Modul $modul
 */
class SubModul extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sub_modul';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['route', 'icon'], 'default', 'value' => null],
            [['urutan'], 'default', 'value' => 0],
            [['is_active'], 'default', 'value' => 1],
            [['modul_id', 'nama_sub_modul', 'label'], 'required'],
            [['modul_id', 'urutan'], 'default', 'value' => null],
            [['modul_id', 'urutan'], 'integer'],
            [['is_active'], 'boolean'],
            [['created_at', 'updated_at'], 'safe'],
            [['nama_sub_modul', 'label'], 'string', 'max' => 100],
            [['route'], 'string', 'max' => 255],
            [['icon'], 'string', 'max' => 50],
            [['modul_id'], 'exist', 'skipOnError' => true, 'targetClass' => Modul::class, 'targetAttribute' => ['modul_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'modul_id' => 'Modul ID',
            'nama_sub_modul' => 'Nama Sub Modul',
            'label' => 'Label',
            'route' => 'Route',
            'icon' => 'Icon',
            'urutan' => 'Urutan',
            'is_active' => 'Is Active',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Modul]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModul()
    {
        return $this->hasOne(Modul::class, ['id' => 'modul_id']);
    }

}
