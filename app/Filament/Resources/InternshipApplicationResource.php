<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InternshipApplicationResource\Pages;
use App\Models\InternshipApplication;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class InternshipApplicationResource extends Resource
{
    protected static ?string $model = InternshipApplication::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'CRM';
    protected static ?int $navigationSort = 4;
    protected static ?string $navigationLabel = 'Internship Applications';
    protected static ?string $recordTitleAttribute = 'full_name';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'admin']) ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) InternshipApplication::where('status', 'new')->count() ?: null;
    }

    public static function form(Form $form): Form
    {
        $readOnly = fn (string $name) => Forms\Components\TextInput::make($name)->disabled();

        return $form->columns(2)->schema([
            $readOnly('full_name'),
            $readOnly('email'),
            $readOnly('phone'),
            $readOnly('city'),
            $readOnly('country'),
            Forms\Components\Select::make('profession')->options(InternshipApplication::english(InternshipApplication::$professions))->disabled(),
            Forms\Components\Select::make('stage')->options(InternshipApplication::english(InternshipApplication::$stages))->disabled(),
            $readOnly('institution'),
            $readOnly('licence_number'),
            Forms\Components\DatePicker::make('preferred_start_date')->disabled(),
            Forms\Components\Textarea::make('motivation')->rows(6)->disabled()->columnSpanFull(),
            Forms\Components\Select::make('status')->options(InternshipApplication::english(InternshipApplication::$statusLabels))->required(),
            Forms\Components\Textarea::make('admin_notes')->rows(3)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('full_name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\TextColumn::make('profession')->badge()
                    ->formatStateUsing(fn (string $state) => InternshipApplication::$professions[$state]['en'] ?? $state),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->formatStateUsing(fn (string $state) => InternshipApplication::$statusLabels[$state]['en'] ?? $state),
                Tables\Columns\TextColumn::make('created_at')->since()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(InternshipApplication::english(InternshipApplication::$statusLabels)),
                Tables\Filters\SelectFilter::make('profession')->options(InternshipApplication::english(InternshipApplication::$professions)),
            ])
            ->actions([
                Tables\Actions\Action::make('cv')
                    ->label('Download CV')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(fn (InternshipApplication $record) => Storage::disk('local')->download($record->cv_path)),
                Tables\Actions\EditAction::make()->label('Review'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInternshipApplications::route('/'),
            'edit'  => Pages\EditInternshipApplication::route('/{record}/edit'),
        ];
    }
}
