<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "jadwal".
 *
 * @property string $kode
 * @property string|null $hari
 * @property string|null $kode_kelas
 *
 * @property Kelas $kodeKelas
 */
class Jadwal extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'jadwal';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['hari', 'kode_kelas'], 'default', 'value' => null],
            [['kode'], 'required'],
            [['kode', 'kode_kelas'], 'string', 'max' => 3],
            [['hari'], 'string', 'max' => 10],
            [['kode'], 'unique'],
            [['kode_kelas'], 'exist', 'skipOnError' => true, 'targetClass' => Kelas::class, 'targetAttribute' => ['kode_kelas' => 'kode']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'kode' => 'Kode',
            'hari' => 'Hari',
            'kode_kelas' => 'Kode Kelas',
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

}
