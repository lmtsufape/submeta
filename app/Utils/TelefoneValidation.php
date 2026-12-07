<?php namespace App\Utils;

    use Illuminate\Support\ServiceProvider;

    class TelefoneValidation
    {
        public function validate($attribute, $value, $parameters, $validator)
        {
            return $this->isValidate($attribute, $value);
        }

        protected function isValidate($attribute, $value)
        {
            // Confere o formato com máscara (XX) 9XXXX-XXXX
            if (!preg_match('/^\(\d{2}\)\s9\d{4}-\d{4}$/', $value)) {
                return false;
            }

            // Extrai apenas os dígitos para validar o conteúdo
            $numero = preg_replace('/\D/', '', $value);

            // Bloqueia sequências repetidas como (11) 11111-1111 ou (99) 99999-9999
            if (preg_match('/^(\d)\1+$/', $numero)) {
                return false;
            }

            // Bloqueia DDD começando ou terminando com 0 (ex: 00, 01, 10, 20)
            if ($numero[0] === '0' || $numero[1] === '0') {
                return false;
            }

            // Bloqueia o número depois do 9 sendo todo repetido (ex: (87) 90000-0000 ou (87) 91111-1111)
            $corpo = substr($numero, 3);
            if (preg_match('/^(\d)\1+$/', $corpo)) {
                return false;
            }

            return true;
        }
    }