<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "program_studi".
 *
 * @property string $kode
 * @property string|null $nama
 *
 * @property Mahasiswa[] $mahasiswas
 */
class ProgramStudi extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'program_studi';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nama'], 'default', 'value' => null],
            [['kode'], 'required'],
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
        ];
    }

    /**
     * Gets query for [[Mahasiswas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMahasiswas()
    {
        return $this->hasMany(Mahasiswa::class, ['program_studi' => 'kode']);
    }

}
