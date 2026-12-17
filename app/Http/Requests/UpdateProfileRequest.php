<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null
            && (!$this->has('administrador') || $user->administradors()->exists())
            && (!$this->has('proponente') || $user->proponentes()->exists())
            && (!$this->has('avaliador') || $user->avaliadors()->exists());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $user = $this->user();

        $requires = $this->has('proponente') && (
            $this->input('proponente.cargo') !== 'Estudante'
            || $this->input('proponente.vinculo') === 'Pós-doutorando'
        );

        return [
            // Dados pessoais
            'user' => [
                'required',
                'array:name,cpf,celular,instituicao',
            ],

            'user.name' => ['required', 'string', 'max:255'],

            'user.cpf' => [
                'required',
                'cpf',
                Rule::unique('users', 'cpf')->ignore($user->id),
            ],

            'user.celular' => ['required', 'string', 'telefone'],

            // Instituição
            'instituicaoSelect' => [
                'required',
                'string',
                'max:255',
                Rule::in(['UFAPE', 'Outra', $user->instituicao]),
            ],

            'user.instituicao' => [
                'exclude_unless:instituicaoSelect,Outra',
                'required',
                'string',
                'max:255',
            ],

            // Administrador
            'administrador' => [
                'sometimes',
                'required',
                'array:matricula',
            ],
            'administrador.matricula' => [
                'required_with:administrador',
                'string',
                'max:255',
            ],

            // Proponente
            'proponente' => [
                'sometimes',
                'required',
                'array:cargo,vinculo,titulacaoMaxima,anoTitulacao,areaFormacao,bolsistaProdutividade,nivel,linkLattes,SIAPE',
            ],

            'proponente.cargo' => [
                'required_with:proponente',
                Rule::in(['Professor', 'Técnico', 'Estudante', 'Outro']),
            ],

            'proponente.vinculo' => [
                'required_with:proponente',
                'string',
                'max:255',
            ],

            'outro' => [
                'exclude_unless:proponente.vinculo,Outro',
                'required',
                'string',
                'max:255',
            ],

            'proponente.titulacaoMaxima' => [
                'nullable',
                Rule::requiredIf($requires),
                'required_with:proponente.anoTitulacao,proponente.areaFormacao,proponente.bolsistaProdutividade',
                Rule::in([
                    'Doutorado',
                    'Mestrado',
                    'Especialização',
                    'Graduação',
                    'Técnico',
                ]),
            ],

            'proponente.anoTitulacao' => [
                'nullable',
                Rule::requiredIf($requires),
                'required_with:proponente.titulacaoMaxima,proponente.areaFormacao,proponente.bolsistaProdutividade,proponente.linkLattes',
                'digits:4',
            ],

            'proponente.areaFormacao' => [
                'nullable',
                Rule::requiredIf($requires),
                'required_with:proponente.titulacaoMaxima,proponente.anoTitulacao,proponente.bolsistaProdutividade,proponente.linkLattes',
                'string',
                'max:255',
            ],

            'proponente.bolsistaProdutividade' => [
                'nullable',
                Rule::requiredIf($requires),
                'required_with:proponente.titulacaoMaxima,proponente.anoTitulacao,proponente.areaFormacao,proponente.linkLattes',
                'in:sim,nao',
            ],

            'proponente.nivel' => [
                'exclude_unless:proponente.bolsistaProdutividade,sim',
                'required',
                'in:1A,1B,1C,1D,2',
            ],

            'proponente.linkLattes' => [
                'nullable',
                Rule::requiredIf($requires),
                'required_with:proponente.titulacaoMaxima,proponente.anoTitulacao,proponente.areaFormacao,proponente.bolsistaProdutividade',
                'link_lattes',
            ],

            'proponente.SIAPE' => [
                'nullable',
                'string',
                'max:255',
            ],

            'curso' => ['nullable', 'array'],

            'curso.*' => [
                'required',
                'integer',
                'distinct',
                'exists:cursos,id',
            ],

            // Avaliador
            'area' => ['nullable', 'array'],

            'area.*' => [
                'required',
                'integer',
                'distinct',
                'exists:area_tematicas,id',
            ],

            'natureza' => ['nullable', 'array'],

            'natureza.*' => [
                'required',
                'integer',
                'distinct',
                'exists:naturezas,id',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'user.name' => 'nome completo',
            'user.cpf' => 'CPF',
            'user.celular' => 'celular',
            'user.instituicao' => 'instituição',
            'administrador.matricula' => 'matrícula',
            'instituicaoSelect' => 'instituição de vínculo',

            'proponente.cargo' => 'cargo',
            'proponente.vinculo' => 'vínculo',
            'proponente.titulacaoMaxima' => 'titulação máxima',
            'proponente.anoTitulacao' => 'ano da titulação',
            'proponente.areaFormacao' => 'área de formação',
            'proponente.bolsistaProdutividade' => 'bolsista de produtividade',
            'proponente.nivel' => 'nível de produtividade',
            'proponente.linkLattes' => 'link do currículo Lattes',
            'proponente.SIAPE' => 'SIAPE',

            'outro' => 'outro vínculo',
            'curso' => 'cursos',
            'curso.*' => 'curso',
            'area' => 'áreas temáticas',
            'area.*' => 'área temática',
            'natureza' => 'naturezas',
            'natureza.*' => 'natureza',
        ];
    }
}
