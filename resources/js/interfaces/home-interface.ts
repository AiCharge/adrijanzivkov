export interface HomeActionsInterface {
    count: number;
    since: string | null;
}

export interface HomeCompetitionInterface {
    isOpen: boolean;
    closesAt: string;
    teams: number;
}
