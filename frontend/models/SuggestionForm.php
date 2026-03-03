<?php

namespace frontend\models;

use yii\base\Model;

/**
 * This is the model class for suggestion form.
 *
 * @property string $name
 * @property string $email
 * @property string $book_title
 * @property string $book_author
 * @property int|null $book_year
 */
class SuggestionForm extends Model
{
    public $name;
    public $email;
    public $book_title;
    public $book_author;
    public $book_year;

    /**
     * Validation rules
     */
    public function rules()
    {
        return [
            [['name', 'email', 'book_title', 'book_author'], 'required', 'message' => 'Це поле обов\'язкове'],
            ['name', 'string', 'min' => 2, 'max' => 50, 'tooShort' => 'Ім\'я занадто коротке.', 'tooLong' => 'Ім\'я занадто довге.'],
            ['email', 'email', 'message' => 'Введіть коректну email адресу'],
            [['book_title', 'book_author'], 'string', 'max' => 255, 'tooLong' => 'Рядок не може бути довшим за 255 символів'],
            ['book_year', 'integer', 'message' => 'Рік має бути числом'],
            ['book_year', 'safe']
        ];
    }

    /**
     * Hints for labels
     */
    public function attributeLabels()
    {
        return [
            'name' => 'Ваше ім\'я',
            'email' => 'Електронна пошта',
            'book_title' => 'Назва книги',
            'book_author' => 'Автор книги',
            'book_year' => 'Рік видання книги',
        ];
    }
}