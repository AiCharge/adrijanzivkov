import type { StorySubmissionStatusOptionInterface } from '@/interfaces/story-submission-interface';

export type SupporterOfferStatusOptionInterface = StorySubmissionStatusOptionInterface;

export interface SupporterOfferInterestOptionInterface {
    value: string;
    label: string;
}

export interface SupporterOfferInterface {
    id: number;
    name: string;
    contact_person: string | null;
    phone: string;
    email: string | null;
    interests: string[];
    message: string | null;
    status: string;
    notes: string | null;
    created_at: string;
}
