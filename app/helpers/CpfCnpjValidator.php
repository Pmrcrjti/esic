<?php

class CpfCnpjValidator
{
    /**
     * CPFs conhecidos de geradores online que devem ser rejeitados
     */
    private static $cpfsInvalidos = [
        '00000000000',
        '11111111111',
        '22222222222',
        '33333333333',
        '44444444444',
        '55555555555',
        '66666666666',
        '77777777777',
        '88888888888',
        '99999999999',
        '12345678909',
        '12345678900',
        '01234567890',
        '11122233344',
        '00000000191',
        '12312312312',
        '00000000000',
        '10000000000',
        '20000000000',
        '30000000000',
        '40000000000',
        '50000000000',
        '60000000000',
        '70000000000',
        '80000000000',
        '90000000000',
        '09876543210',
        '11223344556',
        '99988877766',
        '12121212121',
        '23232323232',
        '34343434343',
        '45454545454',
        '56565656565',
        '67676767676',
        '78787878787',
        '89898989898',
        '90909090909',
        '10101010101',
        '21212121212',
        '32323232323',
        '43434343434',
        '54545454545',
        '65656565656',
        '76767676767',
        '87878787878',
        '98989898989',
        '01010101010',
        '02020202020',
        '03030303030',
        '04040404040',
        '05050505050',
        '06060606060',
        '07070707070',
        '08080808080',
        '09090909090'
    ];

    /**
     * CNPJs conhecidos de geradores online que devem ser rejeitados
     */
    private static $cnpjsInvalidos = [
        '00000000000000',
        '11111111111111',
        '22222222222222',
        '33333333333333',
        '44444444444444',
        '55555555555555',
        '66666666666666',
        '77777777777777',
        '88888888888888',
        '99999999999999',
        '12345678000190',
        '12345678901234',
        '00000000000191',
        '11222333000181',
        '12312312000112',
        '00000000000000',
        '10000000000000',
        '20000000000000',
        '30000000000000',
        '40000000000000',
        '50000000000000',
        '60000000000000',
        '70000000000000',
        '80000000000000',
        '90000000000000',
        '12121212000112',
        '23232323000123',
        '34343434000134',
        '45454545000145',
        '56565656000156',
        '67676767000167',
        '78787878000178',
        '89898989000189',
        '90909090000190',
        '10101010000110',
        '01010101000101'
    ];

    /**
     * Valida CPF com algoritmo oficial e rejeita números comuns de geradores
     *
     * @param string $cpf CPF apenas números
     * @return bool
     */
    public static function validarCPF($cpf)
    {
        // Remove caracteres não numéricos
        $cpf = preg_replace('/\D/', '', $cpf);

        // Verifica se tem 11 dígitos
        if (strlen($cpf) != 11) {
            return false;
        }

        // Rejeita CPFs conhecidos de geradores online
        if (in_array($cpf, self::$cpfsInvalidos)) {
            return false;
        }

        // Rejeita sequências óbvias (todos dígitos iguais)
        if (preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        // Rejeita padrões repetitivos simples
        if (self::isPadraoRepetitivo($cpf)) {
            return false;
        }

        // Validação do primeiro dígito verificador
        $soma = 0;
        for ($i = 0; $i < 9; $i++) {
            $soma += intval($cpf[$i]) * (10 - $i);
        }
        $resto = $soma % 11;
        $digito1 = ($resto < 2) ? 0 : 11 - $resto;

        if ($digito1 != intval($cpf[9])) {
            return false;
        }

        // Validação do segundo dígito verificador
        $soma = 0;
        for ($i = 0; $i < 10; $i++) {
            $soma += intval($cpf[$i]) * (11 - $i);
        }
        $resto = $soma % 11;
        $digito2 = ($resto < 2) ? 0 : 11 - $resto;

        if ($digito2 != intval($cpf[10])) {
            return false;
        }

        return true;
    }

    /**
     * Valida CNPJ com algoritmo oficial e rejeita números comuns de geradores
     *
     * @param string $cnpj CNPJ apenas números
     * @return bool
     */
    public static function validarCNPJ($cnpj)
    {
        // Remove caracteres não numéricos
        $cnpj = preg_replace('/\D/', '', $cnpj);

        // Verifica se tem 14 dígitos
        if (strlen($cnpj) != 14) {
            return false;
        }

        // Rejeita CNPJs conhecidos de geradores online
        if (in_array($cnpj, self::$cnpjsInvalidos)) {
            return false;
        }

        // Rejeita sequências óbvias (todos dígitos iguais)
        if (preg_match('/^(\d)\1{13}$/', $cnpj)) {
            return false;
        }

        // Rejeita padrões repetitivos simples
        if (self::isPadraoRepetitivo($cnpj)) {
            return false;
        }

        // Validação do primeiro dígito verificador
        $soma = 0;
        $multiplicadores = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

        for ($i = 0; $i < 12; $i++) {
            $soma += intval($cnpj[$i]) * $multiplicadores[$i];
        }

        $resto = $soma % 11;
        $digito1 = ($resto < 2) ? 0 : 11 - $resto;

        if ($digito1 != intval($cnpj[12])) {
            return false;
        }

        // Validação do segundo dígito verificador
        $soma = 0;
        $multiplicadores = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

        for ($i = 0; $i < 13; $i++) {
            $soma += intval($cnpj[$i]) * $multiplicadores[$i];
        }

        $resto = $soma % 11;
        $digito2 = ($resto < 2) ? 0 : 11 - $resto;

        if ($digito2 != intval($cnpj[13])) {
            return false;
        }

        return true;
    }

    /**
     * Detecta padrões repetitivos simples que são comuns em geradores
     *
     * @param string $numero CPF ou CNPJ apenas números
     * @return bool
     */
    private static function isPadraoRepetitivo($numero)
    {
        $tamanho = strlen($numero);

        // Verifica sequências crescentes (123456789...)
        $sequenciaCrescente = true;
        for ($i = 1; $i < $tamanho - 1; $i++) {
            if (intval($numero[$i]) != (intval($numero[$i - 1]) + 1) % 10) {
                $sequenciaCrescente = false;
                break;
            }
        }
        if ($sequenciaCrescente) {
            return true;
        }

        // Verifica sequências decrescentes (987654321...)
        $sequenciaDecrescente = true;
        for ($i = 1; $i < $tamanho - 1; $i++) {
            if (intval($numero[$i]) != (intval($numero[$i - 1]) - 1 + 10) % 10) {
                $sequenciaDecrescente = false;
                break;
            }
        }
        if ($sequenciaDecrescente) {
            return true;
        }

        // Verifica padrão alternado simples (010101... ou 121212...)
        if ($tamanho >= 6) {
            $primeiros2 = substr($numero, 0, 2);
            $padrao = str_repeat($primeiros2, ceil($tamanho / 2));
            if (substr($padrao, 0, $tamanho) === $numero) {
                return true;
            }
        }

        // Verifica se mais de 80% dos dígitos são iguais
        $contagem = array_count_values(str_split($numero));
        $maxRepetido = max($contagem);
        if ($maxRepetido / $tamanho > 0.8) {
            return true;
        }

        return false;
    }

    /**
     * Formata CPF para exibição
     *
     * @param string $cpf CPF apenas números
     * @return string CPF formatado (000.000.000-00)
     */
    public static function formatarCPF($cpf)
    {
        $cpf = preg_replace('/\D/', '', $cpf);
        if (strlen($cpf) != 11) {
            return $cpf;
        }
        return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $cpf);
    }

    /**
     * Formata CNPJ para exibição
     *
     * @param string $cnpj CNPJ apenas números
     * @return string CNPJ formatado (00.000.000/0000-00)
     */
    public static function formatarCNPJ($cnpj)
    {
        $cnpj = preg_replace('/\D/', '', $cnpj);
        if (strlen($cnpj) != 14) {
            return $cnpj;
        }
        return preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $cnpj);
    }

    /**
     * Valida CPF ou CNPJ automaticamente baseado no tamanho
     *
     * @param string $documento CPF ou CNPJ
     * @return array ['valido' => bool, 'tipo' => 'cpf'|'cnpj'|null, 'mensagem' => string]
     */
    public static function validar($documento)
    {
        $documento = preg_replace('/\D/', '', $documento);

        if (strlen($documento) == 11) {
            $valido = self::validarCPF($documento);
            return [
                'valido' => $valido,
                'tipo' => 'cpf',
                'mensagem' => $valido ? 'CPF válido' : 'CPF inválido ou não aceito'
            ];
        } elseif (strlen($documento) == 14) {
            $valido = self::validarCNPJ($documento);
            return [
                'valido' => $valido,
                'tipo' => 'cnpj',
                'mensagem' => $valido ? 'CNPJ válido' : 'CNPJ inválido ou não aceito'
            ];
        } else {
            return [
                'valido' => false,
                'tipo' => null,
                'mensagem' => 'Documento deve ter 11 (CPF) ou 14 (CNPJ) dígitos'
            ];
        }
    }
}
