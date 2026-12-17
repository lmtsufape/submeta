@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css"
          integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
@endsection

@section('content')

    <div class="container" style="margin-top: 3rem;">
        <form id="formEditUser" method="POST" action="{{ route('perfil.edit') }}">
            @csrf

            <input type="hidden" name="tipo" value="{{ $user->tipo }}">

            @if(session('mensagem'))
                <div class="col-md-12" style="margin-top: 5px;">
                    <div class="alert alert-success">
                        <p>{{session('mensagem')}}</p>
                    </div>
                </div>
            @endif

         
            <div class="card shadow bg-white" style="border-radius:12px; border-width:0px;">
                <div class="card-header"
                        style="border-top-left-radius: 12px; border-top-right-radius: 12px; background-color: #fff">
                    <div class="d-flex justify-content-between align-items-center"
                            style="margin-top: 9px; margin-bottom:6px">
                        <h5 class="card-title mb-0"
                            style="font-size:25px; font-family:Arial, Helvetica, sans-serif; color:#1492E6">Meus
                            dados</h5>
                        <h6 class="card-title mb-0" style="color:red">* Campos obrigatórios</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center"
                                    style="margin-bottom:6px">
                                <h5 class="card-title mb-0"
                                    style="font-size:20px; font-family:Arial, Helvetica, sans-serif; font-family:Arial, Helvetica, sans-serif; ">
                                    Informações pessoais</h5>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="email" class="col-form-label">{{ __('E-mail*') }}</label>
                                <input id="email" name="user[email]" type="email" class="form-control" value="{{$user->email}}"
                                        disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name" class="col-form-label">{{ __('Nome Completo*') }}</label>
                                <input id="name" type="text"
                                        class="form-control @error('user.name') is-invalid @enderror" name="user[name]"
                                        value="{{ $user->name }}" required autocomplete="name" autofocus>

                                @error('user.name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cpf" class="col-form-label">{{ __('CPF*') }}</label>
                                <input id="cpf" type="text"
                                        class="form-control @error('user.cpf') is-invalid @enderror" name="user[cpf]"
                                        value="{{ $user->cpf }}" required autocomplete="cpf" autofocus>

                                @error('user.cpf')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="celular" class="col-form-label">{{ __('Celular*') }}</label>
                                <input id="celular" type="text"
                                        class="form-control @error('user.celular') is-invalid @enderror"
                                        name="user[celular]" value="{{ $user->celular }}" required
                                        autocomplete="celular" autofocus>

                                @error('user.celular')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center"
                                    style="margin-bottom:6px">
                                <h5 class="card-title mb-0"
                                    style="font-size:20px; font-family:Arial, Helvetica, sans-serif; font-family:Arial, Helvetica, sans-serif; ">
                                    Instituição</h5>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="col-form-label">{{ __('Instituição de Vínculo*') }}</label>
                                <select style="display: inline" onchange="showInstituicao()"
                                        class="form-control @error('instituicaoSelect') is-invalid @enderror"
                                        name="instituicaoSelect" id="instituicaoSelect">
                                    <option value="" disabled hidden>-- Instituição --</option>
                                    @if($user->instituicao != "UFAPE")
                                        <option value="{{ $user->instituicao }}"
                                                selected>{{ $user->instituicao }}</option>
                                    @endif
                                    <option @if( $user->instituicao == "UFAPE") selected @endif value="UFAPE">
                                        Universidade Federal do Agreste de Pernambuco - UFAPE
                                    </option>
                                    <option @if(old('instituicaoSelect')=="Outra" ) selected
                                            @endif value="Outra">Outra
                                    </option>
                                </select>

                                @error('instituicaoSelect')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12" id="displayOutro" style="display: none;">
                            <div class="form-group">
                                <label for="instituicao"
                                        class="col-form-label">{{ __('Digite a Instituição*') }}</label>
                                <input id="instituicao" type="text"
                                        class="form-control @error('user.instituicao') is-invalid @enderror"
                                        name="user[instituicao]" value="{{ old('instituicao') }}"
                                        placeholder="Digite o nome da Instituição" autocomplete="instituicao"
                                        autofocus>
                                @error('user.instituicao')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        @if($user->administradors)
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="matricula" class="col-form-label">{{ __('Matricula*') }}</label>
                                    <input id="matricula" type="text"
                                        class="form-control @error('administrador.matricula') is-invalid @enderror"
                                        name="administrador[matricula]" value="{{ $user->administradors->matricula }}" required
                                        autocomplete="matricula" autofocus>

                                    @error('administrador.matricula')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        @if($user->avaliadors)
                            <div class="col-md-6">
                                <label for="area" class="col-form-label">{{ __('Área temática:') }}</label>
                                <select style="display: inline"
                                        class="form-control @error('avaliador.area') is-invalid @enderror" name="area[]"
                                        id="area" multiple="multiple">
                                    @foreach ($areaTematica as $area)
                                        <option value="{{ $area->id }}" id="area{{$area->id}}"
                                                @if((empty(old('avaliador.area')) && $user->avaliador->areaTematicas->contains($area->id)) || (!empty(old('avaliador.area')) && in_array($area->id, old('avaliador.area')))) selected @endif>{{ $area->nome }}</option>
                                    @endforeach
                                </select>
                                @error('avaliador.area')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="area" class="col-form-label">{{ __('Natureza:') }}</label>
                                <br>
                                @foreach($naturezas as $natureza)
                                    <input type="checkbox" name="natureza[]" id="natureza{{$natureza->id}}"
                                            value="{{$natureza->id}}"
                                            @if((empty(old('avaliador.natureza')) && $user->avaliador->naturezas->contains($natureza->id)) || (!empty(old('avaliador.natureza')) && in_array($natureza->id, old('avaliador.natureza')))) checked @endif>
                                    <label class="form-check-label" for="natureza{{$natureza->id}}">
                                        {{ $natureza->nome }}
                                    </label>
                                @endforeach
                            </div>
                        @endif

                        @if($user->proponentes)
                            @if(isset($proponente) && $proponente->titulacaoMaxima != 'Técnico')
                                <div class="col-md-12 mb-2">
                                    <label for="curso"
                                        class="col-form-label">{{ __('Cursos em que leciona*:') }}</label>
                                    <br>
                                    <div class="row col-md-12">
                                        @foreach($cursos as $curso)
                                            @if($curso->nome == "Outro Curso")
                                                <div id="divOutroCurso" class="col-sm-6" style="display: none">
                                                    <input type="checkbox" name="curso[]"
                                                        id="curso{{$curso->id}}"
                                                        value="{{$curso->id}}">
                                                    <label class="form-check-label" for="curso{{$curso->id}}">
                                                        {{ $curso->nome }}
                                                    </label>
                                                </div>
                                            @else
                                                <div class="col-sm-6">
                                                    <input type="checkbox" name="curso[]" id="curso{{$curso->id}}"
                                                        value="{{$curso->id}}"
                                                        @if((empty(old('curso')) && $proponente->cursos->contains($curso->id)) || (!empty(old('curso')) && in_array($curso->id, old('curso')))) checked
                                                            @endif>
                                                    <label class="form-check-label" for="curso{{$curso->id}}">
                                                        {{ $curso->nome }}
                                                    </label>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cargo" class="col-form-label">{{ __('Cargo*') }}</label>
                                    <select id="cargo" name="proponente[cargo]"
                                            class="form-control @error('cargo') is-invalid @enderror"
                                            onchange="">
                                        <option value="" disabled selected hidden>-- Cargo --</option>
                                        
                                        <option @if( $proponente && $proponente->cargo =='Professor' ) selected
                                                @endif value="Professor">Professor
                                        </option>
                                        <option @if( $proponente && $proponente->cargo =='Técnico' ) selected
                                                @endif value="Técnico">Técnico
                                        </option>
                                        <option @if( $proponente && $proponente->cargo =='Outro' ) selected
                                                @endif value="Outro">Outro
                                        </option>
                                    
                                    </select>

                                    @error('proponente.cargo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="vinculo" class="col-form-label">{{ __('Vínculo*') }}</label>
                                    <select name="proponente[vinculo]" id="vinculo"
                                            class="form-control @error('proponente.vinculo') is-invalid @enderror"
                                            onchange="outroVinculo()">
                                        <option value="" disabled selected hidden>-- Vínculo --</option>
                                        
                                        <option @if($proponente && $proponente->vinculo =='Servidor na ativa' ) selected
                                                @endif value="Servidor na ativa">Servidor na ativa
                                        </option>
                                        <option @if($proponente && $proponente->vinculo =='Servidor aposentado' ) selected
                                                @endif value="Servidor aposentado">Servidor aposentado
                                        </option>
                                        <option @if($proponente && $proponente->vinculo =='Professor visitante' ) selected
                                                @endif value="Professor visitante">Professor visitante
                                        </option>
                                        <option @if($proponente && $proponente->vinculo =='Pós-doutorando' ) selected
                                                @endif value="Pós-doutorando">Pós-doutorando
                                        </option>
                                        <option @if($proponente && $proponente->vinculo =='Outro' ) selected
                                                @endif value="Outro">Outro
                                        </option>
                                        @if ($proponente && $proponente->vinculo !='Servidor na ativa' && $proponente->vinculo !='Servidor aposentado' && $proponente->vinculo !='Professor visitante' && $proponente->vinculo !='Pós-doutorando' && $proponente->vinculo !='Outro')
                                            <option value="{{ $proponente->vinculo }}"
                                                    selected>{{ $proponente->vinculo }}</option>
                                        @endif
                                    
                                    </select>

                                    @error('proponente.vinculo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12" style="display: none;" id="divOutro">
                                <div class="form-group">
                                    <label for="outro" class="col-form-label">{{ __('Qual?*') }}</label>
                                    <input id="outro" type="text"
                                            class="form-control @error('proponente.outro') is-invalid @enderror"
                                            name="proponente[outro]"
                                            placeholder="Escreva aqui o seu vínculo com a instituição."
                                            value="{{ old('proponente.outro') }}">

                                    @error('proponente.outro')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12" id="proponente" style="display: block;">
                                <div class="form-row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="titulacaoMaxima"
                                                    class="col-form-label">{{ __('Titulação Máxima*') }}</label>
                                            <select id="titulacaoMaxima"
                                                    class="form-control @error('proponente.titulacaoMaxima') is-invalid @enderror"
                                                    name="proponente[titulacaoMaxima]" value="{{ old('titulacaoMaxima') }}"
                                                    autocomplete="nome" , onchange="curso()">
                                                <option value="" disabled selected hidden>-- Titulação --
                                                </option>
                                                @isset($proponente)
                                                    <option @if( $proponente->titulacaoMaxima =='Doutorado' ) selected
                                                            @endif value="Doutorado">Doutorado
                                                    </option>
                                                    <option @if( $proponente->titulacaoMaxima =='Mestrado' ) selected
                                                            @endif value="Mestrado">Mestrado
                                                    </option>
                                                    <option @if( $proponente->titulacaoMaxima =='Especialização' ) selected
                                                            @endif value="Especialização">Especialização
                                                    </option>
                                                    <option @if( $proponente->titulacaoMaxima =='Graduação' ) selected
                                                            @endif value="Graduação">Graduação
                                                    </option>
                                                    <option @if( $proponente->titulacaoMaxima =='Técnico' ) selected
                                                            @endif value="Técnico">Técnico
                                                    </option>
                                                @else
                                                    <option value="Doutorado">Doutorado</option>
                                                    <option value="Mestrado">Mestrado</option>
                                                    <option value="Especialização">Especialização</option>
                                                    <option value="Graduação">Graduação</option>
                                                    <option value="Técnico">Técnico</option>
                                                @endisset
                                            </select>

                                            @error('proponente.titulacaoMaxima')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="anoTitulacao"
                                                    class="col-form-label">{{ __('Ano da Titulação*') }}</label>
                                            <input id="anoTitulacao" type="text"
                                                    class="form-control @error('proponente.anoTitulacao') is-invalid @enderror"
                                                    name="proponente[anoTitulacao]"
                                                    value="@isset($proponente){{$proponente->anoTitulacao}}@endisset"
                                                    autocomplete="nome">

                                            @error('proponente.anoTitulacao')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="areaFormacao"
                                                    class="col-form-label">{{ __('Área de Formação*') }}</label>
                                            <input id="areaFormacao" type="text"
                                                    class="form-control @error('proponente.areaFormacao') is-invalid @enderror"
                                                    name="proponente[areaFormacao]"
                                                    value="@isset($proponente){{$proponente->areaFormacao}}@endisset"
                                                    autocomplete="nome">

                                            @error('proponente.areaFormacao')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="SIAPE" class="col-form-label">{{ __('SIAPE') }}</label>
                                            <input id="SIAPE" type="text"
                                                    class="form-control @error('proponente.SIAPE') is-invalid @enderror"
                                                    name="proponente[SIAPE]"
                                                    value="@isset($proponente){{$proponente->SIAPE}}@endisset"
                                                    autocomplete="nome">

                                            @error('proponente.SIAPE')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="linkLattes"
                                                    class="col-form-label">{{ __('Link do currículo Lattes*') }}</label>
                                            <input id="linkLattes" type="text"
                                                    class="form-control @error('proponente.linkLattes') is-invalid @enderror"
                                                    name="proponente[linkLattes]"
                                                    value="@isset($proponente){{$proponente->linkLattes}}@endisset"
                                                    autocomplete="nome">

                                            @error('proponente.linkLattes')
                                            <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="bolsistaProdutividade"
                                                    class="col-form-label">{{ __('Bolsista de Produtividade*') }}</label><br>
                                            <select name="proponente[bolsistaProdutividade]" id="bolsistaProdutividade"
                                                    class="form-control @error('proponente.bolsistaProdutividade') is-invalid @enderror"
                                                    onchange="mudarNivel()">
                                                <option value="" disabled selected hidden>-- Bolsista --
                                                </option>
                                                
                                                    <option @if( $proponente && $proponente->bolsistaProdutividade =='nao' ) selected
                                                            @endif value="nao">Não
                                                    </option>
                                                    <option @if( $proponente && $proponente->bolsistaProdutividade =='sim' ) selected
                                                            @endif value="sim">Sim
                                                    </option>
                                                
                                            </select>
                                            @error('proponente.bolsistaProdutividade')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        @if(isset($proponente) && $proponente->bolsistaProdutividade =='sim')
                                            <div class="form-group" id="nivelInput" style="display: block;">
                                                <label for="nivel"
                                                        class="col-form-label">{{ __('Nível*') }}</label>
                                                <select name="proponente[nivel]" id="nivel"
                                                        class="form-control @error('proponente.nivel') is-invalid @enderror">
                                                    <option value="" disabled selected hidden></option>
                                                    <option @if( $proponente && $proponente->nivel =='1A' ) selected
                                                            @endif value="1A">1A
                                                    </option>
                                                    <option @if( $proponente && $proponente->nivel =='1B' ) selected
                                                            @endif value="1B">1B
                                                    </option>
                                                    <option @if( $proponente && $proponente->nivel =='1C' ) selected
                                                            @endif value="1C">1C
                                                    </option>
                                                    <option @if( $proponente && $proponente->nivel =='1D' ) selected
                                                            @endif value="1D">1D
                                                    </option>
                                                    <option @if( $proponente && $proponente->nivel =='2' ) selected
                                                            @endif value="2">2
                                                    </option>
                                                </select>
                                                @error('proponente.nivel')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        @else
                                            <div class="form-group" id="nivelInput" style="display: none;">
                                                <label for="nivel"
                                                        class="col-form-label">{{ __('Nível*') }}</label>
                                                <select name="proponente[nivel]" id="nivel"
                                                        class="form-control @error('proponente.nivel') is-invalid @enderror">
                                                    <option value="" disabled selected hidden></option>
                                                    <option value="1A">1A</option>
                                                    <option value="1B">1B</option>
                                                    <option value="1C">1C</option>
                                                    <option value="1D">1D</option>
                                                    <option value="2">2</option>
                                                </select>
                                                @error('proponente.nivel')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif



                    
                        <div class="col-md-12">
                            <div>
                                <hr>
                            </div>
                            <div class="d-flex justify-content-between">
                                <div>
                                    <a class="btn btn-light botao-form" href="{{ route('home') }}"
                                        style="color:red; margin-left:5px;">Cancelar</a>
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-success botao-form">
                                        {{ __('Atualizar') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
  
        </form>

        <div class="card mt-4 shadow bg-white" style="border-radius:12px; border-width:0px;">
            <div class="card-header"
                    style="border-top-left-radius: 12px; border-top-right-radius: 12px; background-color: #fff">
                    <div class="d-flex justify-content-between align-items-center"
                            style="margin-top: 9px; margin-bottom:6px">
                        <h5 class="card-title mb-0"
                            style="font-size:25px; font-family:Arial, Helvetica, sans-serif; color:#1492E6">Alterar senha</h5>
                        
                    </div>
            </div>
            <div class="card-body">

                <form method="POST"
                    action="{{ route('perfil.password.update') }}">

                    @csrf
                    @method('PATCH')

                    <div class="row">
                        @foreach ([
                            'senha_atual' => 'Senha atual',
                            'nova_senha' => 'Nova senha',
                            'nova_senha_confirmation' => 'Confirmar nova senha'
                        ] as $campo => $label)

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="{{ $campo }}">
                                        {{ $label }}
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="password"
                                        id="{{ $campo }}"
                                        name="{{ $campo }}"
                                        class="form-control @error($campo, 'password') is-invalid @enderror"
                                        autocomplete="{{ $campo === 'senha_atual' ? 'current-password' : 'new-password' }}"
                                        required
                                    >

                                    @error($campo, 'password')
                                        <span class="invalid-feedback">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>

                        @endforeach
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success">
                            Alterar senha
                        </button>
                    </div>
                </form>
            </div>
        </div>
       
            
    </div>
 
@endsection
@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"
            integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script type="text/javascript">
        $("#area").select2({
            placeholder: 'Selecione as áreas temáticas',
            allowClear: true
        });
    </script>

    <script type="text/javascript">
        //var emailInput = document.getElementById('email');
        //emailInput.disabled = true;

        $(document).ready(function () {
            $('#cpf').mask('000.000.000-00');
            $('#celular').mask('(00) 00000-0000');
        });

        function limpa_formulário_cep() {
            //Limpa valores do formulário de cep.
            document.getElementById('rua').value = ("");
            document.getElementById('bairro').value = ("");
            document.getElementById('cidade').value = ("");
            document.getElementById('uf').value = ("");
        }

        function meu_callback(conteudo) {
            if (!("erro" in conteudo)) {
                //Atualiza os campos com os valores.
                document.getElementById('rua').value = (conteudo.logradouro);
                document.getElementById('bairro').value = (conteudo.bairro);
                document.getElementById('cidade').value = (conteudo.localidade);
                document.getElementById('uf').value = (conteudo.uf);
            } //end if.
            else {
                //CEP não Encontrado.
                limpa_formulário_cep();
                alert("CEP não encontrado.");
            }
        }

        function pesquisacep(valor) {
            //Nova variável "cep" somente com dígitos.
            var cep = valor.replace(/\D/g, '');
            //Verifica se campo cep possui valor informado.
            if (cep != "") {
                //Expressão regular para validar o CEP.
                var validacep = /^[0-9]{8}$/;
                //Valida o formato do CEP.
                if (validacep.test(cep)) {
                    //Preenche os campos com "..." enquanto consulta webservice.
                    document.getElementById('rua').value = "...";
                    document.getElementById('bairro').value = "...";
                    document.getElementById('cidade').value = "...";
                    document.getElementById('uf').value = "...";
                    //Cria um elemento javascript.
                    var script = document.createElement('script');
                    //Sincroniza com o callback.
                    script.src = 'https://viacep.com.br/ws/' + cep + '/json/?callback=meu_callback';
                    //Insere script no documento e carrega o conteúdo.
                    document.body.appendChild(script);
                } //end if.
                else {
                    //cep é inválido.
                    limpa_formulário_cep();
                    alert("Formato de CEP inválido.");
                }
            } //end if.
            else {
                //cep sem valor, limpa formulário.
                limpa_formulário_cep();
            }
        };

        function mudar() {
            var divProponente = document.getElementById('proponente');
            var comboBoxTipo = document.getElementById('tipo');

            if (comboBoxTipo.value == "proponente") {
                divProponente.style.display = "block";
            } else {
                divProponente.style.display = "none";
            }
        }


        function outroVinculo() {
            var comboBoxVinculo = document.getElementById('vinculo');
            var divOutro = document.getElementById('divOutro');

            if (comboBoxVinculo.value === "Outro") {
                divOutro.style.display = "block";
            } else {
                divOutro.style.display = "none";
            }
        }

        function mudarNivel() {
            var bolsista = document.getElementById('bolsistaProdutividade');
            var nivel = document.getElementById('nivelInput');

            if (bolsista.value === "sim") {
                nivel.style.display = "block";
            } else {
                nivel.style.display = "none";
            }
        }

        function showInstituicao() {
            var instituicao = document.getElementById('instituicao');
            var instituicaoSelect = document.getElementById('instituicaoSelect');
            var divOutroCurso = document.getElementById('divOutroCurso');

            if (instituicaoSelect.value === "Outra") {
                document.getElementById("displayOutro").style.display = "block";
                divOutroCurso.style.display = "block";
                instituicao.parentElement.style.display = '';
                document.getElementById('instituicao').value = "";
            } else if (instituicaoSelect.value === "UFAPE") {
                document.getElementById("displayOutro").style.display = "none";
            }

            if(instituicaoSelect.value != "Outra")
            {
                divOutroCurso.style.display = "none";
            }
        }

   

        window.onload = showInstituicao();
    </script>
@endsection