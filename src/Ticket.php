<?php
class Ticket
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->title =$title ;
        $this->description =$description ;
        $this->priority =$priority ;
        $this->status =$status ;


    }    
    public function display(): void{
        echo "ID :" . $this->id . "\n";
        echo "Titre :" . $this->title . "\n";
        echo "Description :" . $this->description . "\n";
        echo "Priorité :" . $this->priority . "\n";
        echo "Etat :" . $this->status . "\n";
    }       
    public function getId(): int
    {
        return $this->id;

    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function getPriority(): string
    {
        return $this->priority;
    
    }
    public function getStatus(): string
    {
        return $this->status;
    }

    public function changeTitle(string $newTitle): void
{
    if (trim($newTitle) === "") {
        throw new InvalidArgumentException("Titre invalide.");
    }

    $this->title = $newTitle;
}
    public function changePriority(string $newPriority): void
{
    $allowedPriorities = [
        "basse",
        "normale",
        "haute",
        "critique"
    ];

    if (!in_array($newPriority, $allowedPriorities, true)) {
        throw new InvalidArgumentException("Priorite invalide.");
    }

    $this->priority = $newPriority;
}
    public function close(): void
    {
        $this->status = "ferme";
    }

}
