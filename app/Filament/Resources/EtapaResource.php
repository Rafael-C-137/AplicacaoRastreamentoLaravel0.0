<?php
namespace App\Filament\Resources;
use App\Filament\Resources\EtapaResource\Pages;
use App\Models\Etapa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
class EtapaResource extends Resource
{
    protected static ?string $model = Etapa::class;
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $navigationLabel = 'Etapas';
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('frete_id')->label('Frete (código)')
                ->relationship('frete','codigo_rastreio')->searchable()->preload()->required(),
            Forms\Components\TextInput::make('descricao')->label('Descrição')->required()->maxLength(255),
        ]);
    }
    public static function table(Table $table): Table
    {
        return $table->columns([
                Tables\Columns\TextColumn::make('frete.codigo_rastreio')->label('Código')->searchable(),
                Tables\Columns\TextColumn::make('descricao')->label('Descrição')->searchable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->actions([Tables\Actions\ViewAction::make(), Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }
    public static function getPages(): array
    {
        return ['index'=>Pages\ListEtapas::route('/'),'create'=>Pages\CreateEtapa::route('/create'),
            'view'=>Pages\ViewEtapa::route('/{record}'),'edit'=>Pages\EditEtapa::route('/{record}/edit')];
    }
}
