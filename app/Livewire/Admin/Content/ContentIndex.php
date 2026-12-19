<?php

namespace App\Livewire\Admin\Content;

use App\Models\CoreValue;
use App\Models\Mission;
use App\Models\Pillar;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Konten')]
class ContentIndex extends Component
{
    public string $tab = 'pillars';

    public ?int $pillarId = null;

    public string $pillar_title_id = '';

    public string $pillar_title_en = '';

    public string $pillar_lead_id = '';

    public string $pillar_lead_en = '';

    public string $pillar_body_id = '';

    public string $pillar_body_en = '';

    public string $pillar_icon = 'software';

    public int $pillar_sort = 0;

    public ?int $valueId = null;

    public string $value_label_id = '';

    public string $value_label_en = '';

    public string $value_definition_id = '';

    public string $value_definition_en = '';

    public int $value_sort = 0;

    public ?int $missionId = null;

    public string $mission_body_id = '';

    public string $mission_body_en = '';

    public int $mission_sort = 0;

    public function editPillar(int $id): void
    {
        $pillar = Pillar::findOrFail($id);

        $this->pillarId = $pillar->id;
        $this->pillar_title_id = $pillar->t('title', 'id') ?? '';
        $this->pillar_title_en = $pillar->t('title', 'en') ?? '';
        $this->pillar_lead_id = $pillar->t('lead', 'id') ?? '';
        $this->pillar_lead_en = $pillar->t('lead', 'en') ?? '';
        $this->pillar_body_id = $pillar->t('body', 'id') ?? '';
        $this->pillar_body_en = $pillar->t('body', 'en') ?? '';
        $this->pillar_icon = $pillar->icon ?: 'software';
        $this->pillar_sort = (int) $pillar->sort_order;
    }

    public function savePillar(): void
    {
        $this->validate([
            'pillar_title_id' => ['required', 'string', 'max:200'],
            'pillar_title_en' => ['required', 'string', 'max:200'],
        ]);

        $payload = [
            'title' => ['id' => $this->pillar_title_id, 'en' => $this->pillar_title_en],
            'lead' => ['id' => $this->pillar_lead_id, 'en' => $this->pillar_lead_en],
            'body' => ['id' => $this->pillar_body_id, 'en' => $this->pillar_body_en],
            'icon' => $this->pillar_icon,
            'sort_order' => $this->pillar_sort,
        ];

        if ($this->pillarId) {
            Pillar::findOrFail($this->pillarId)->update($payload);
            session()->flash('status', 'Pilar diperbarui.');
        } else {
            Pillar::create($payload);
            session()->flash('status', 'Pilar ditambahkan.');
        }

        $this->resetPillar();
    }

    public function deletePillar(int $id): void
    {
        Pillar::findOrFail($id)->delete();
        session()->flash('status', 'Pilar dihapus.');
    }

    public function resetPillar(): void
    {
        $this->reset([
            'pillarId', 'pillar_title_id', 'pillar_title_en', 'pillar_lead_id', 'pillar_lead_en',
            'pillar_body_id', 'pillar_body_en', 'pillar_icon', 'pillar_sort',
        ]);
        $this->pillar_icon = 'software';
        $this->resetValidation();
    }

    public function editValue(int $id): void
    {
        $value = CoreValue::findOrFail($id);

        $this->tab = 'values';
        $this->valueId = $value->id;
        $this->value_label_id = $value->t('label', 'id') ?? '';
        $this->value_label_en = $value->t('label', 'en') ?? '';
        $this->value_definition_id = $value->t('definition', 'id') ?? '';
        $this->value_definition_en = $value->t('definition', 'en') ?? '';
        $this->value_sort = (int) $value->sort_order;
    }

    public function saveValue(): void
    {
        $this->validate([
            'value_label_id' => ['required', 'string', 'max:120'],
            'value_label_en' => ['required', 'string', 'max:120'],
        ]);

        $payload = [
            'label' => ['id' => $this->value_label_id, 'en' => $this->value_label_en],
            'definition' => ['id' => $this->value_definition_id, 'en' => $this->value_definition_en],
            'sort_order' => $this->value_sort,
        ];

        if ($this->valueId) {
            CoreValue::findOrFail($this->valueId)->update($payload);
            session()->flash('status', 'Nilai diperbarui.');
        } else {
            CoreValue::create($payload);
            session()->flash('status', 'Nilai ditambahkan.');
        }

        $this->resetValue();
    }

    public function deleteValue(int $id): void
    {
        CoreValue::findOrFail($id)->delete();
        session()->flash('status', 'Nilai dihapus.');
    }

    public function resetValue(): void
    {
        $this->reset([
            'valueId', 'value_label_id', 'value_label_en', 'value_definition_id',
            'value_definition_en', 'value_sort',
        ]);
        $this->resetValidation();
    }

    public function editMission(int $id): void
    {
        $mission = Mission::findOrFail($id);

        $this->tab = 'missions';
        $this->missionId = $mission->id;
        $this->mission_body_id = $mission->t('body', 'id') ?? '';
        $this->mission_body_en = $mission->t('body', 'en') ?? '';
        $this->mission_sort = (int) $mission->sort_order;
    }

    public function saveMission(): void
    {
        $this->validate([
            'mission_body_id' => ['required', 'string', 'max:500'],
            'mission_body_en' => ['required', 'string', 'max:500'],
        ]);

        $payload = [
            'body' => ['id' => $this->mission_body_id, 'en' => $this->mission_body_en],
            'sort_order' => $this->mission_sort,
        ];

        if ($this->missionId) {
            Mission::findOrFail($this->missionId)->update($payload);
            session()->flash('status', 'Misi diperbarui.');
        } else {
            Mission::create($payload);
            session()->flash('status', 'Misi ditambahkan.');
        }

        $this->resetMission();
    }

    public function deleteMission(int $id): void
    {
        Mission::findOrFail($id)->delete();
        session()->flash('status', 'Misi dihapus.');
    }

    public function resetMission(): void
    {
        $this->reset(['missionId', 'mission_body_id', 'mission_body_en', 'mission_sort']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.content.index', [
            'pillars' => Pillar::ordered()->get(),
            'values' => CoreValue::ordered()->get(),
            'missions' => Mission::ordered()->get(),
        ]);
    }
}
