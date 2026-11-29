<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "mata_kuliah".
 *
 * @property string $kode
 * @property string $nama
 * @property int $sks
 *
 * @property Kelas[] $kelas
 */
class MataKuliah extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mata_kuliah';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['kode', 'nama', 'sks'], 'required'],
            [['sks'], 'integer'],
            [['kode'], 'string', 'max' => 3],
            [['nama'], 'string', 'max' => 32],
            [['kode'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'kode' => 'Kode',
            'nama' => 'Nama',
            'sks' => 'Sks',
        ];
    }

    /**
     * Gets query for [[Kelas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKelas()
    {
        return $this->hasMany(Kelas::class, ['kode_mk' => 'kode']);
    }

}
