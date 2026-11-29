<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "forms".
 *
 * @property string $kode_kelas
 * @property string $nim
 *
 * @property Kelas $kodeKelas
 * @property Mahasiswa $nim0
 */
class Forms extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'forms';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['kode_kelas', 'nim'], 'required'],
            [['kode_kelas'], 'string', 'max' => 3],
            [['nim'], 'string', 'max' => 10],
            [['kode_kelas', 'nim'], 'unique', 'targetAttribute' => ['kode_kelas', 'nim']],
            [['kode_kelas'], 'exist', 'skipOnError' => true, 'targetClass' => Kelas::class, 'targetAttribute' => ['kode_kelas' => 'kode']],
            [['nim'], 'exist', 'skipOnError' => true, 'targetClass' => Mahasiswa::class, 'targetAttribute' => ['nim' => 'nim']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'kode_kelas' => 'Kode Kelas',
            'nim' => 'Nim',
        ];
    }

    /**
     * Gets query for [[KodeKelas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKodeKelas()
    {
        return $this->hasOne(Kelas::class, ['kode' => 'kode_kelas']);
    }

    /**
     * Gets query for [[Nim0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNim0()
    {
        return $this->hasOne(Mahasiswa::class, ['nim' => 'nim']);
    }

}
