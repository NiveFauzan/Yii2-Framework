<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "mahasiswa".
 *
 * @property string $nim
 * @property string|null $nama
 * @property string|null $program_studi
 *
 * @property ProgramStudi $programStudi
 */
class Mahasiswa extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mahasiswa';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nama', 'program_studi'], 'default', 'value' => null],
            [['nim'], 'required'],
            [['nim'], 'string', 'max' => 10],
            [['nama'], 'string', 'max' => 64],
            [['program_studi'], 'string', 'max' => 3],
            [['nim'], 'unique'],
            [['program_studi'], 'exist', 'skipOnError' => true, 'targetClass' => ProgramStudi::class, 'targetAttribute' => ['program_studi' => 'kode']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'nim' => 'Nim',
            'nama' => 'Nama',
            'program_studi' => 'Program Studi',
        ];
    }

    /**
     * Gets query for [[ProgramStudi]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProgramStudi()
    {
        return $this->hasOne(ProgramStudi::class, ['kode' => 'program_studi']);
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($insert) {
            $user = new User();

            $user->username = $this->nim;
            $user->nim = $this->nim;
            $user->email = $this->nim . '@example.invalid';

            // Password sementara menggunakan NIM
            $user->setPassword($this->nim);

            $user->generateAuthKey();

            $user->password_changed = 0;

            if (!$user->save()) {
                Yii::error($user->errors, 'account-creation');

                throw new \RuntimeException(
                    'Gagal membuat akun mahasiswa.'
                );
            }
        }
    }

}
