<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "dosen".
 *
 * @property string $nid
 * @property string $nama
 *
 * @property Kelas[] $kelas
 */
class Dosen extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dosen';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nid', 'nama'], 'required'],
            [['nid'], 'string', 'max' => 10],
            [['nama'], 'string', 'max' => 32],
            [['nid'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'nid' => 'Nid',
            'nama' => 'Nama',
        ];
    }

    /**
     * Gets query for [[Kelas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKelas()
    {
        return $this->hasMany(Kelas::class, ['nid' => 'nid']);
    }

}
