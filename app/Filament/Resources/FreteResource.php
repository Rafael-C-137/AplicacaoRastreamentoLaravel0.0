<?php
namespace App\Filament\Resources;
use App\Enums\FreteStatus;
use App\Filament\Resources\FreteResource\Pages;
use App\Filament\Resources\FreteResource\RelationManagers\EtapasRelationManager;
use App\Helpers;
use App\Models\Frete;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
class FreteResource extends Resource
{
    protected static ?string $model = Frete::class;
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationLabel = 'Fretes';
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('origem')->required()->maxLength(255),
            Forms\Components\TextInput::make('destino')->required()->maxLength(255),
            Forms\Components\TextInput::make('codigo_rastreio')->required()->maxLength(20)
                ->unique(ignoreRecord: true)
                ->default(fn () => Helpers::geraCodigoRastreioUnico()),
            Forms\Components\Select::make('status')->required()
                ->options(FreteStatus::options())
                ->default(FreteStatus::EM_TRANSITO->value),
            Forms\Components\Select::make('remetente_id')->label('Remetente')->relationship('remetente','nome')->searchable()->preload()->required(),
            Forms\Components\Select::make('destinatario_id')->label('Destinatário')->relationship('destinatario','nome')->searchable()->preload()->required(),
        ]);
    }
    public static function table(Table $table): Table
    {
        return $table->columns([
                Tables\Columns\TextColumn::make('codigo_rastreio')->label('Código')->searchable()->copyable(),
                Tables\Columns\TextColumn::make('origem')->searchable(),
                Tables\Columns\TextColumn::make('destino')->searchable(),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof FreteStatus ? $state->value : $state)
                    ->color(fn ($state) => $state instanceof FreteStatus ? $state->corFilament() : 'gray'),
                Tables\Columns\TextColumn::make('etapas_count')->label('Etapas')->counts('etapas')->sortable(),
                Tables\Columns\TextColumn::make('remetente.nome')->label('Remetente')->searchable(),
                Tables\Columns\TextColumn::make('destinatario.nome')->label('Destinatário')->searchable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([Tables\Filters\SelectFilter::make('status')->options(FreteStatus::options())])
            ->defaultSort('created_at', 'desc')
            ->actions([Tables\Actions\ViewAction::make(), Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }
    public static function getRelations(): array { return [EtapasRelationManager::class]; }
    public static function getPages(): array
    {
        return ['index'=>Pages\ListFretes::route('/'),'create'=>Pages\CreateFrete::route('/create'),
            'view'=>Pages\ViewFrete::route('/{record}'),'edit'=>Pages\EditFrete::route('/{record}/edit')];
    }
}
