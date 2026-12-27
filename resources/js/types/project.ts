export interface Project {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
    cover: "BG.png" | "BG-2.png" | "BG-3.png";
}
