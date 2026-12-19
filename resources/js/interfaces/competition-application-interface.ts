import type { StorySubmissionStatusOptionInterface } from '@/interfaces/story-submission-interface';

export type CompetitionApplicationStatusOptionInterface = StorySubmissionStatusOptionInterface;

export type CompetitionCallStatusOptionInterface = StorySubmissionStatusOptionInterface;

export interface CompetitionCallSummaryInterface {
    teams: number;
    called: number;
    confirmed: number;
    /** Accepted teams we couldn't reach, including the ones we sent a message to. */
    noAnswer: number;
    messageSent: number;
    declined: number;
    attending: number;
    minors: number;
    laptops: number;
    withoutLaptop: number;
    /** How many t-shirts of each size, for the members who come or were not asked yet. */
    tshirts: Record<string, number>;
}

export interface CompetitionParticipantInterface {
    id: number;
    position: number;
    submitted_name: string | null;
    name: string;
    email: string | null;
    birth_year: number | null;
    is_minor: boolean | null;
    is_attending: boolean | null;
    tshirt_size: string | null;
}

export interface CompetitionApplicationInterface {
    id: number;
    idea: string;
    team_name: string;
    members: string[];
    phone: string;
    email: string | null;
    school: string | null;
    status: string;
    call_status: string;
    called_at: string | null;
    brings_laptop: boolean | null;
    notes: string | null;
    created_at: string;
    participants?: CompetitionParticipantInterface[];
    participants_count?: number;
    attending_count?: number;
}
