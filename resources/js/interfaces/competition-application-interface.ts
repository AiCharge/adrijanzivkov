import type { StorySubmissionStatusOptionInterface } from '@/interfaces/story-submission-interface';

export type CompetitionApplicationStatusOptionInterface = StorySubmissionStatusOptionInterface;

export interface CompetitionApplicationInterface {
    id: number;
    idea: string;
    team_name: string;
    members: string[];
    phone: string;
    email: string | null;
    school: string | null;
    has_minors: boolean;
    status: string;
    notes: string | null;
    created_at: string;
}
