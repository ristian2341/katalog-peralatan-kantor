export type EquipmentCondition = 'baik' | 'perlu_perbaikan' | 'rusak';

export type EquipmentItem = {
    id: number;
    code: string;
    name: string;
    category: string;
    quantity: number;
    condition: EquipmentCondition;
    location: string;
    notes: string | null;
};
