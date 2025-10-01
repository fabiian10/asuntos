<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OficioResource\Pages;
use App\Filament\Resources\OficioResource\RelationManagers;
use App\Models\Oficio;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\Wizard\Step;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Wizard\FeatureFlag;
use Illuminate\Support\HtmlString;



class OficioResource extends Resource
{
    protected static ?string $model = Oficio::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static string $view = 'filament.pages.correspondencia';
    
    protected static ?string $navigationGroup = 'Correspondencia';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Wizard::make([
                    Step::make('Información del Oficio')
                    ->columns(3)
                    ->icon('heroicon-o-document-text')
                    ->completedIcon('heroicon-o-hand-thumb-up')
                    ->schema([
                        Forms\Components\TextInput::make('carpeta')
                            ->label('Carpeta'),
                        Forms\Components\DatePicker::make('fecha_oficio')
                            ->label('Fecha de Oficio o Queja'),
                        Forms\Components\TimePicker::make('hora_aproximada')
                            ->label('Hora Aproximada'),
                        Forms\Components\TextInput::make('area_informante')
                            ->label('Area del Informante'),
                        Forms\Components\TextInput::make('quejoso')
                            ->label('Quejoso'),
                        Forms\Components\TextInput::make('origen_queja')
                            ->label('Origen de la Queja'),
                        Forms\Components\Select::make('genero')
                            ->label('Genero')
                            ->options([
                                'MASCULINO' => 'MASCULINO',
                                'FEMENINO' => 'FEMENINO',
                            ]),
                        Forms\Components\TextInput::make('edad')
                            ->label('Edad')
                            ->numeric(),
                        Forms\Components\TextInput::make('oficio_o_queja')
                            ->label('Oficio o Queja'),
                        Forms\Components\TextInput::make('acto_concreto')
                            ->label('Acto Concreto'),
                        Forms\Components\TextInput::make('presuntos_infractores')
                            ->label('Presuntos Infractores'),
                        Forms\Components\TextInput::make('puesto_cargo')
                            ->label('Puesto/Cargo'),
                        Forms\Components\Select::make('genero_infractor')
                            ->label('Genero del Infractor')
                            ->options([
                                'MASCULINO' => 'MASCULINO',
                                'FEMENINO' => 'FEMENINO',
                            ]),
                        Forms\Components\TextInput::make('mujeres')
                            ->label('Mujeres')
                            ->numeric(),
                        Forms\Components\TextInput::make('hombres')
                            ->label('Hombres')
                            ->numeric(),
                        Forms\Components\TextInput::make('personal_c5i')
                            ->label('Personal C5I'),
                        Forms\Components\TextInput::make('corporacion')
                            ->label('Corporacion'),
                    ]),
                    Step::make('Detalles del Oficio')
                    ->columns(3)
                    ->icon('heroicon-o-document-duplicate')
                    ->completedIcon('heroicon-o-hand-thumb-up')
                    ->schema([
                        Forms\Components\TextInput::make('actuacion')
                            ->label('Actuacion'),
                        Forms\Components\DatePicker::make('fecha_ultima_actuacion')
                            ->label('Fecha de ultima actuación'),
                        // Forms\Components\TextInput::make('dias_sin_actuacion')
                        //     ->label('Dias sin Actuacion')
                        //     ->numeric(),
                        Forms\Components\DatePicker::make('fecha_acuerdo_inicio')
                            ->label('Fecha de Acuerdo de Inicio'),
                        Forms\Components\Select::make('tiene_firma')
                            ->label('Tiene Firma')
                            ->options([
                                '1' => 'CON FIRMA',
                                '0' => 'SIN FIRMA',
                            ]),               
                        Forms\Components\TextInput::make('estado_actual')
                            ->label('Estado Actual'),
                        Forms\Components\TextInput::make('subestatus1')
                            ->label('Subestatus 1'),
                        Forms\Components\TextInput::make('subestatus2')
                            ->label('Subestatus 2'),
                        Forms\Components\DatePicker::make('fecha_estado_actual')
                            ->label('Fecha del Estado Actual'),
                        Forms\Components\Select::make('conducta_grave')
                            ->label('Conducta Grave')
                            ->options([
                                '1' => 'CON FIRMA',
                                '0' => 'SIN FIRMA',
                            ]),
                        Forms\Components\DatePicker::make('fecha_inicio_instruccion')
                            ->label('Fecha de Inicio de Instruccion'),
                        Forms\Components\TextInput::make('departamento_resguardo')
                            ->label('Departamento de Resguardo'),
                        Forms\Components\TextInput::make('donde_esta_carpeta')
                            ->label('Donde esta la carpeta'),
                        Forms\Components\DatePicker::make('fecha_chj')
                            ->label('Fecha_CHJ'),
                        Forms\Components\TextInput::make('pad')
                            ->label('#Pad'),
                        Forms\Components\Select::make('cerrada')
                            ->label('Cerrada')
                            ->options([
                                '1' => 'SI',
                                '0' => 'NO',
                            ]),     
                        Forms\Components\DatePicker::make('fecha_resolucion')
                            ->label('Fecha de Resolucion'),
                        Forms\Components\TextInput::make('resoluciones')
                            ->label('Resoluciones'),
                        Forms\Components\TextInput::make('recurso_inconformidad')
                            ->label('Recurso de Inconformidad'),                                                                       
                    ]),
                    Step::make('Detalles de sesión')
                    ->columns(3)
                    ->icon('heroicon-o-calendar')
                    ->completedIcon('heroicon-o-hand-thumb-up')
                    ->schema([
                        Forms\Components\DatePicker::make('fecha_sesion')
                            ->label('Fecha Sesion'),
                        Forms\Components\Toggle::make('audiencia_celebrada')
                            ->label('Audiencia Celebrada')
                            ->inline(false),
                        Forms\Components\DatePicker::make('fecha_audiencia')
                            ->label('Fecha de Audiencia'),
                        Forms\Components\TextInput::make('asunto_prioridad')
                            ->label('Asuntos de Prioridad'),
                        Forms\Components\TextInput::make('concepto_asunto_prioridad')
                            ->label('Concepto de Asunto de Prioridad'),
                        Forms\Components\Select::make('resguardante')
                            ->label('Resguardante')
                            ->options([
                                'OPCION 1' => 'OPCION 1',
                                'OPCION 2' => 'OPCION 2',
                            ]),
                        Forms\Components\TextInput::make('recomendacion')
                            ->label('#Recomendacion'),
                        Forms\Components\Toggle::make('tiene_propuesta')
                            ->label('Tiene Propuesta')
                            ->inline(false),
                        Forms\Components\TextInput::make('cumplimiento')
                            ->label('Cumplimiento'),
                        Forms\Components\TextInput::make('vista_a')
                            ->label('Vista A'),
                        Forms\Components\TextInput::make('oficio')
                            ->label('Oficio'),
                        Forms\Components\DatePicker::make('fecha_vista')
                            ->label('Fecha Vista'),
                        Forms\Components\TextInput::make('concepto_propuesta_vista')
                            ->label('Concepto Propuesta Vista'),
                        Forms\Components\TextInput::make('infractor_final')
                            ->label('Infractor Final'),
                        Forms\Components\TextInput::make('observaciones')
                            ->label('Observaciones'),
                        Forms\Components\TextInput::make('presunta_falta')
                            ->label('Presunta Falta'),
                        Forms\Components\TextInput::make('ubicacion_hechos')
                            ->label('Ubicacion de los Hechos'),
                        Forms\Components\Select::make('municipio')
                            ->label('Municipio')
                            ->options([
                                'ACUITZIO' => 'ACUITZIO',
                                'AGUILILLA' => 'AGUILILLA',
                                'ALVARO OBREGON' => 'ALVARO OBREGON',
                                'ANGAMACUTIRO' => 'ANGAMACUTIRO',
                                'ANGANGUEO' => 'ANGANGUEO',
                                'APATZINGAN' => 'APATZINGAN',
                                'APORO' => 'APORO',
                                'AQUILA' => 'AQUILA',
                                'ARIO' => 'ARIO',
                                'ARTEAGA' => 'ARTEAGA',
                                'BRISEÑAS' => 'BRISEÑAS',
                                'BUENAVISTA' => 'BUENAVISTA',
                                'CARACUARO' => 'CARACUARO',
                                'COAHUAYANA' => 'COAHUAYANA',
                                'COALCOMAN DE VAZQUEZ PALLARES' => 'COALCOMAN DE VAZQUEZ PALLARES',
                                'COENEO' => 'COENEO',
                                'CONTEPEC' => 'CONTEPEC',
                                'COPANDARO' => 'COPANDARO',
                                'COTIJA' => 'COTIJA',
                                'CUITZEO' => 'CUITZEO',
                                'CHARAPAN' => 'CHARAPAN',
                                'CHARO' => 'CHARO',
                                'CHAVINDA' => 'CHAVINDA',
                                'CHERAN' => 'CHERAN',
                                'CHILCHOTA' => 'CHILCHOTA',
                                'CHINICUILA' => 'CHINICUILA',
                                'CHUCANDIRO' => 'CHUCANDIRO',
                                'CHURINTZIO' => 'CHURINTZIO',
                                'CHURUMUCO' => 'CHURUMUCO',
                                'ECUANDUREO' => 'ECUANDUREO',
                                'EPITACIO HUERTA' => 'EPITACIO HUERTA',
                                'ERONGARICUARO' => 'ERONGARICUARO',
                                'GABRIEL ZAMORA' => 'GABRIEL ZAMORA',
                                'HIDALGO' => 'HIDALGO',
                                'LA HUACANA' => 'LA HUACANA',
                                'HUANDACAREO' => 'HUANDACAREO',
                                'HUANIQUEO' => 'HUANIQUEO',
                                'HUETAMO' => 'HUETAMO',
                                'HUIRAMBA' => 'HUIRAMBA',
                                'INDAPARAPEO' => 'INDAPARAPEO',
                                'IRIMBO' => 'IRIMBO',
                                'IXTLAN' => 'IXTLAN',
                                'JACONA' => 'JACONA',
                                'JIMENEZ' => 'JIMENEZ',
                                'JIQUILPAN' => 'JIQUILPAN',
                                'JUAREZ' => 'JUAREZ',
                                'JUNGAPEO' => 'JUNGAPEO',
                                'LAGUNILLAS' => 'LAGUNILLAS',
                                'MADERO' => 'MADERO',
                                'MARAVATIO' => 'MARAVATIO',
                                'MARCOS CASTELLANOS' => 'MARCOS CASTELLANOS',
                                'LAZARO CARDENAS' => 'LAZARO CARDENAS',
                                'MORELIA' => 'MORELIA',
                                'MORELOS' => 'MORELOS',
                                'MUGICA' => 'MUGICA',
                                'NAHUATZEN' => 'NAHUATZEN',
                                'NOCUPETARO' => 'NOCUPETARO',
                                'NUEVO PARANGARICUTIRO' => 'NUEVO PARANGARICUTIRO',
                                'NUEVO URECHO' => 'NUEVO URECHO',
                                'NUMARAN' => 'NUMARAN',
                                'OCAMPO' => 'OCAMPO',
                                'PAJACUARAN' => 'PAJACUARAN',
                                'PANINDICUARO' => 'PANINDICUARO',
                                'PARACUARO' => 'PARACUARO',
                                'PARACHO' => 'PARACHO',
                                'PATZCUARO' => 'PATZCUARO',
                                'PENJAMILLO' => 'PENJAMILLO',
                                'PERIBAN' => 'PERIBAN',
                                'LA PIEDAD' => 'LA PIEDAD',
                                'PUREPERO' => 'PUREPERO',
                                'PURUANDIRO' => 'PURUANDIRO',
                                'QUERENDARO' => 'QUERENDARO',
                                'QUIROGA' => 'QUIROGA',
                                'COJUMATLAN DE REGULES' => 'COJUMATLAN DE REGULES',
                                'LOS REYES' => 'LOS REYES',
                                'SAHUAYO' => 'SAHUAYO',
                                'SAN LUCAS' => 'SAN LUCAS',
                                'SANTA ANA MAYA' => 'SANTA ANA MAYA',
                                'SALVADOR ESCALANTE' => 'SALVADOR ESCALANTE',
                                'SENGUIO' => 'SENGUIO',
                                'SUSUPUATO' => 'SUSUPUATO',
                                'TACAMBARO' => 'TACAMBARO',
                                'TANCITARO' => 'TANCITARO',
                                'TANGAMANDAPIO' => 'TANGAMANDAPIO',
                                'TANGANCICUARO' => 'TANGANCICUARO',
                                'TANHUATO' => 'TANHUATO',
                                'TARETAN' => 'TARETAN',
                                'TARIMBARO' => 'TARIMBARO',
                                'TEPALCATEPEC' => 'TEPALCATEPEC',
                                'TINGAMBATO' => 'TINGAMBATO',
                                'TINGUINDIN' => 'TINGUINDIN',
                                'TIQUICHEO DE NICOLAS ROMERO' => 'TIQUICHEO DE NICOLAS ROMERO',
                                'TLALPUJAHUA' => 'TLALPUJAHUA',
                                'TLAZAZALCA' => 'TLAZAZALCA',
                                'TOCUMBO' => 'TOCUMBO',
                                'TUMBISCATIO' => 'TUMBISCATIO',
                                'TURICATO' => 'TURICATO',
                                'TUXPAN' => 'TUXPAN',
                                'TUZANTLA' => 'TUZANTLA',
                                'TZINTZUNTZAN' => 'TZINTZUNTZAN',
                                'TZITZIO' => 'TZITZIO',
                                'URUAPAN' => 'URUAPAN',
                                'VENUSTIANO CARRANZA' => 'VENUSTIANO CARRANZA',
                                'VILLAMAR' => 'VILLAMAR',
                                'VISTA HERMOSA' => 'VISTA HERMOSA',
                                'YURECUARO' => 'YURECUARO',
                                'ZACAPU' => 'ZACAPU',
                                'ZAMORA' => 'ZAMORA',
                                'ZINAPARO' => 'ZINAPARO',
                                'ZINAPECUARO' => 'ZINAPECUARO',
                                'ZIRACUARETIRO' => 'ZIRACUARETIRO',
                                'ZITACUARO' => 'ZITACUARO',
                                'JOSE SIXTO VERDUZCO' => 'JOSE SIXTO VERDUZCO',
                            ]),
                        Forms\Components\TextInput::make('clave_region')
                            ->label('Clave Region'),
                        Forms\Components\TextInput::make('sector')
                            ->label('Sector'),
                        Forms\Components\TextInput::make('tipo_falta')
                            ->label('Tipo Falta'),
                        Forms\Components\TextInput::make('criterios_uso_fuerza')
                            ->label('Criterios Uso Fuerza'),
                        Forms\Components\TextInput::make('resumen_hechos')
                            ->label('Resumen Hechos'),                                                                     
                    ]),
                    Step::make('Detalles de la Falta')
                    ->columns(3)
                    ->icon('heroicon-o-folder')
                    ->completedIcon('heroicon-o-hand-thumb-up')
                    ->schema([
                        Forms\Components\TextInput::make('anio')
                            ->label('Año')
                            ->numeric(),
                        Forms\Components\TextInput::make('mes')
                            ->label('Mes')
                            ->numeric(),
                        Forms\Components\TextInput::make('dia')
                            ->label('Día')
                            ->numeric(),
                        Forms\Components\TextInput::make('anio_r')
                            ->label('Año R')
                            ->numeric(),
                        Forms\Components\TextInput::make('mes_r')
                            ->label('Mes R')
                            ->numeric(),                                                                          
                        Forms\Components\TextInput::make('region')
                            ->label('Region'),                        
                        Forms\Components\TextInput::make('anio_s')
                            ->label('Año S')
                            ->numeric(),
                        Forms\Components\TextInput::make('mes_s')
                            ->label('Mes S')
                            ->numeric(),
                        Forms\Components\TextInput::make('anio_r2')
                            ->label('Año R2')
                            ->numeric(),
                        Forms\Components\TextInput::make('anio_i')
                            ->label('Año I')
                            ->numeric(),
                        Forms\Components\TextInput::make('duracion_caso_meses')
                            ->label('Duracion Caso Meses')
                            ->numeric(),
                        Forms\Components\TextInput::make('inicio_fin')
                            ->label('Inicio Fin'),
                        Forms\Components\TextInput::make('duracion_comision_mes')
                            ->label('Duracion Comision Mes')
                            ->numeric(),
                        Forms\Components\Toggle::make('modificar')
                            ->label('Modificar')
                            ->inline(false),
                        Forms\Components\Toggle::make('eliminar')
                            ->label('Eliminar')
                            ->inline(false),
                    ]),
                ])
                ->columnSpanFull()
                ->skippable(),
            ]);
            $action->createAnother(false)
                  ->label('Guardar');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('carpeta')
                    ->sortable(),
                Tables\Columns\TextColumn::make('fecha_oficio')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('edad')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('fecha_ultima_actuacion')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('dias_sin_actuacion')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('fecha_acuerdo_inicio')
                    ->date()
                    ->sortable(),
                Tables\Columns\IconColumn::make('tiene_firma')
                    ->boolean(),
                Tables\Columns\TextColumn::make('fecha_estado_actual')
                    ->date()
                    ->sortable(),
                Tables\Columns\IconColumn::make('conducta_grave')
                    ->boolean(),
                Tables\Columns\TextColumn::make('fecha_inicio_instruccion')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('fecha_resolucion')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('fecha_sesion')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('fecha_audiencia')
                    ->date()
                    ->sortable(),
                Tables\Columns\IconColumn::make('asunto_prioridad')
                    ->boolean(),
                Tables\Columns\IconColumn::make('tiene_propuesta')
                    ->boolean(),
                Tables\Columns\TextColumn::make('duracion_caso_meses')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('duracion_comision_mes')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('modificar')
                    ->boolean(),
                Tables\Columns\IconColumn::make('eliminar')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->actions([
                //Tables\Actions\EditAction::make(),
                //Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                    // Tables\Actions\BulkActionGroup::make([
                    //     Tables\Actions\DeleteBulkAction::make(),
                    // ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOficios::route('/'),
            'create' => Pages\CreateOficio::route('/create'),
            'edit' => Pages\EditOficio::route('/{record}/edit'),
        ];
    }
}
