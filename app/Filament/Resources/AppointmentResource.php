<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AppointmentResource\Pages;
use App\Filament\Resources\AppointmentResource\RelationManagers;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'العمليات';
    protected static ?string $navigationLabel = 'المواعيد';
    protected static ?string $modelLabel = 'موعد';
    protected static ?string $pluralModelLabel = 'المواعيد';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('patient_name')
                    ->label('اسم المريض')
                    ->required(),
                Forms\Components\TextInput::make('patient_phone')
                    ->label('هاتف المريض')
                    ->tel()
                    ->required(),
                Forms\Components\Select::make('doctor_id')
                    ->label('الطبيب')
                    ->relationship('doctor', 'name_ar')
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('service_id')
                    ->label('الخدمة')
                    ->relationship('service', 'title_ar')
                    ->searchable()
                    ->preload(),
                Forms\Components\DatePicker::make('appointment_date')
                    ->label('التاريخ')
                    ->required(),
                Forms\Components\TimePicker::make('appointment_time')
                    ->label('الوقت')
                    ->required(),
                Forms\Components\Select::make('status')
                    ->label('الحالة')
                    ->options([
                        Appointment::STATUS_PENDING => 'قيد الانتظار',
                        Appointment::STATUS_CONFIRMED => 'مؤكد',
                        Appointment::STATUS_CANCELLED => 'ملغي',
                    ])
                    ->required(),
                Forms\Components\Textarea::make('notes')
                    ->label('ملاحظات')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('patient_name')
                    ->label('المريض')
                    ->searchable(),
                Tables\Columns\TextColumn::make('patient_phone')
                    ->label('الهاتف')
                    ->searchable(),
                Tables\Columns\TextColumn::make('doctor.name_ar')
                    ->label('الطبيب')
                    ->sortable(),
                Tables\Columns\TextColumn::make('service.title_ar')
                    ->label('الخدمة')
                    ->sortable(),
                Tables\Columns\TextColumn::make('appointment_date')
                    ->label('التاريخ')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('appointment_time')
                    ->label('الوقت'),
                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        Appointment::STATUS_CONFIRMED => 'مؤكد',
                        Appointment::STATUS_CANCELLED => 'ملغي',
                        default => 'قيد الانتظار',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        Appointment::STATUS_CONFIRMED => 'success',
                        Appointment::STATUS_CANCELLED => 'danger',
                        default => 'warning',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('تاريخ التحديث')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('appointment_date', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListAppointments::route('/'),
            'create' => Pages\CreateAppointment::route('/create'),
            'view' => Pages\ViewAppointment::route('/{record}'),
            'edit' => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }
}
