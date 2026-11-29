<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "kelas".
 *
 * @property string $kode
 * @property string $nama
 * @property string $ruang
 * @property string $jam
 * @property string $nid
 * @property string $kode_mk
 *
 * @property Forms[] $forms
 * @property Jadwal[] $jadwals
 * @property MataKuliah $kodeMk
 * @property Dosen $n
 * @property Mahasiswa[] $nims
 */
class Kelas extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'kelas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['kode', 'nama', 'ruang', 'jam', 'nid', 'kode_mk'], 'required'],
            [['kode', 'kode_mk'], 'string', 'max' => 3],
            [['nama'], 'string', 'max' => 64],
            [['ruang'], 'string', 'max' => 32],
            [['jam'], 'string', 'max' => 20],
            [['nid'], 'string', 'max' => 10],
            [['kode'], 'unique'],
            [['nid'], 'exist', 'skipOnError' => true, 'targetClass' => Dosen::class, 'targetAttribute' => ['nid' => 'nid']],
            [['kode_mk'], 'exist', 'skipOnError' => true, 'targetClass' => MataKuliah::class, 'targetAttribute' => ['kode_mk' => 'kode']],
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
            'ruang' => 'Ruang',
            'jam' => 'Jam',
            'nid' => 'Nid',
            'kode_mk' => 'Kode Mk',
        ];
    }

    /**
     * Gets query for [[Forms]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getForms()
    {
        return $this->hasMany(Forms::class, ['kode_kelas' => 'kode']);
    }

    /**
     * Gets query for [[Jadwals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJadwals()
    {
        return $this->hasMany(Jadwal::class, ['kode_kelas' => 'kode']);
    }

    /**
     * Gets query for [[KodeMk]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKodeMk()
    {
        return $this->hasOne(MataKuliah::class, ['kode' => 'kode_mk']);
    }

    /**
     * Gets query for [[N]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getN()
    {
        return $this->hasOne(Dosen::class, ['nid' => 'nid']);
    }

    /**
     * Gets query for [[Nims]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNims()
    {
        return $this->hasMany(Mahasiswa::class, ['nim' => 'nim'])->viaTable('forms', ['kode_kelas' => 'kode']);
    }

}
