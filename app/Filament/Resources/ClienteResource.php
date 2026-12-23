<?php
namespace App\Filament\Resources;
use App\Filament\Resources\ClienteResource\Pages;
use App\Models\Cliente;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
class ClienteResource extends Resource
{
    protected static ?string $model = Cliente::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Clientes';
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nome')->required()->maxLength(255),
            Forms\Components\TextInput::make('telefone')->required()->tel()->maxLength(20)
                ->unique(ignoreRecord: true)->helperText('Somente números, com DDD.'),
        ]);
    }
    public static function table(Table $table): Table
    {
        return $table->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('nome')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('telefone')->searchable()->copyable(),
                Tables\Columns\TextColumn::make('enviados_count')->label('Enviados')->counts('enviados')->sortable(),
                Tables\Columns\TextColumn::make('recebidos_count')->label('Recebidos')->counts('recebidos')->sortable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->actions([Tables\Actions\ViewAction::make(), Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }
    public static function getPages(): array
    {
        return ['index'=>Pages\ListClientes::route('/'),'create'=>Pages\CreateCliente::route('/create'),
            'view'=>Pages\ViewCliente::route('/{record}'),'edit'=>Pages\EditCliente::route('/{record}/edit')];
    }
}
